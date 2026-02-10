<?php

namespace Source\Models\System\Support;

use Source\Core\Model;

/**
 * Class ModelSupportTicket
 *
 * Business model for "support_tickets" table.
 *
 * Table: support_tickets
 * PK: id (BIGINT UNSIGNED AI)
 * Columns:
 *  - school_id       (BIGINT UNSIGNED)                                      [required]
 *  - requester_role  (ENUM: admin|gestor_escola|responsavel)                [required]
 *  - status          (ENUM: open|pending|closed)                            [required, default: open]
 *  - messages        (LONGTEXT, JSON encoded array of message objects)      [required]
 *  - created_at      (TIMESTAMP)
 *  - updated_at      (TIMESTAMP)
 */
class ModelSupportTicket extends Model
{
    /** @var string[] Allowed requester roles */
    public const ROLES = ["admin", "gestor_escola", "responsavel"];

    /** @var string[] Allowed ticket statuses */
    public const STATUSES = ["open", "pending", "closed"];

    /** @var string Default ticket status */
    public const DEFAULT_STATUS = "open";

    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct(
            "support_tickets",
            ["id"],                                               // protected
            ["school_id", "requester_role", "status", "messages"] // required
        );
    }

    /**
     * Initialize entity with basic validation.
     *
     * @param int         $schoolId
     * @param string      $requesterRole  One of self::ROLES
     * @param array|null  $messages       Array of message objects (see addMessage structure)
     * @param string|null $status         One of self::STATUSES (default: open)
     * @return self|null
     */
    public function bootstrap(
        int $schoolId,
        int $userId,
        string $requesterRole,
        ?array $messages = null,
        ?string $status = null
    ): ?self {
        $payload = [
            "school_id"      => $schoolId,
            "requester_role" => $requesterRole,
            "status"         => $status ?: self::DEFAULT_STATUS,
            "messages"       => $messages ?? []
        ];

        $errors = self::validateData($payload);
        if (!empty($errors)) {
            $this->message()->warning($errors);
            return null;
        }

        $this->school_id = (int)$schoolId;
        $this->user_id = (int)$userId;
        $this->requester_role = $requesterRole;
        $this->status = $payload["status"];
        $this->messages = $this->encodeMessages($payload["messages"]);

        return $this;
    }

    /**
     * Centralized input validation.
     *
     * @param array $data
     * @return string|null Error list (HTML) or null when OK
     */
    public static function validateData(array $data): ?string
    {
        $errors = "";

        // school_id
        $sid = $data["school_id"] ?? null;
        if (!is_numeric($sid) || (int)$sid <= 0) {
            $errors .= "Invalid school reference.<br>";
        }

        // requester_role
        $role = (string)($data["requester_role"] ?? "");
        if ($role === "" || !in_array($role, self::ROLES, true)) {
            $errors .= "Invalid requester role. Allowed: " . implode(", ", self::ROLES) . ".<br>";
        }

        // status
        $status = (string)($data["status"] ?? "");
        if ($status === "" || !in_array($status, self::STATUSES, true)) {
            $errors .= "Invalid status. Allowed: " . implode(", ", self::STATUSES) . ".<br>";
        }

        // messages
        $messages = $data["messages"] ?? [];
        if (!is_array($messages)) {
            $errors .= "Messages must be an array.<br>";
        } else {
            foreach ($messages as $index => $msg) {
                $msgErrors = self::validateMessage($msg);
                if ($msgErrors) {
                    $errors .= "Message #{$index}: {$msgErrors}<br>";
                }
            }
        }

        return $errors ?: null;
    }

    /**
     * Validate a single message structure.
     * Expected structure:
     * [
     *   "author_role" => string (one of self::ROLES),
     *   "text"        => string (non-empty),
     *   "meta"        => array  (optional),
     *   "created_at"  => string (ISO 8601; optional - filled automatically when using addMessage)
     * ]
     *
     * @param mixed $message
     * @return string|null
     */
    public static function validateMessage($message): ?string
    {
        if (!is_array($message)) {
            return "Message must be an associative array.";
        }

        $errors = "";

        $author = $message["author_role"] ?? "";
        if (!in_array($author, self::ROLES, true)) {
            $errors .= "Invalid 'author_role'. ";
        }

        $text = trim((string)($message["text"] ?? ""));
        if ($text === "") {
            $errors .= "Empty 'text'. ";
        }

        if (isset($message["meta"]) && !is_array($message["meta"])) {
            $errors .= "'meta' must be an array. ";
        }

        if (isset($message["created_at"]) && !is_string($message["created_at"])) {
            $errors .= "'created_at' must be a string (ISO 8601). ";
        }

        return $errors ?: null;
    }

    /**
     * Override save to normalize fields and guarantee JSON messages.
     *
     * @return bool
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Fill the required fields: school_id, requester_role, status and messages.");
            return false;
        }

        // Normalize
        $this->school_id = (int)$this->school_id;
        $this->requester_role = in_array($this->requester_role, self::ROLES, true) ? $this->requester_role : self::ROLES[0];
        $this->status = in_array($this->status, self::STATUSES, true) ? $this->status : self::DEFAULT_STATUS;

        // Ensure messages is a JSON string
        if (is_array($this->messages)) {
            $this->messages = $this->encodeMessages($this->messages);
        } else {
            // Try to decode and re-encode to validate structure
            $decoded = json_decode((string)$this->messages, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                $this->messages = $this->encodeMessages([]);
            } else {
                $this->messages = $this->encodeMessages($decoded);
            }
        }

        return parent::save();
    }

    /**
     * Append a message to the messages JSON field.
     *
     * @param string     $authorRole One of self::ROLES
     * @param string     $text       Message text (will be trimmed)
     * @param array|null $meta       Optional metadata (array)
     * @return bool
     */
    public function addMessage(string $authorRole, string $text, ?array $meta = null): bool
    {
        $messages = $this->messagesArray() ?? [];

        $entry = [
            "author_role" => $authorRole,
            "text" => trim($text),
            "meta" => $meta ?? [],
            "created_at" => gmdate("c")
        ];

        $error = self::validateMessage($entry);
        if ($error) {
            $this->message()->warning($error);
            return false;
        }

        $messages[] = $entry;
        $this->messages = $this->encodeMessages($messages);

        return true;
    }

    /**
     * Return decoded messages as array.
     *
     * @return array|null
     */
    public function messagesArray(): ?array
    {
        if (empty($this->messages)) {
            return null;
        }

        $decoded = json_decode((string)$this->messages, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        return $decoded;
    }

    /**
     * Set ticket status to "closed".
     *
     * @return void
     */
    public function close(): void
    {
        $this->status = "closed";
    }

    /**
     * Set ticket status to "pending".
     *
     * @return void
     */
    public function setPending(): void
    {
        $this->status = "pending";
    }

    /**
     * Reopen ticket (status "open").
     *
     * @return void
     */
    public function reopen(): void
    {
        $this->status = "open";
    }

    /**
     * Fetch all tickets by school sorted by id DESC.
     *
     * @param int    $schoolId
     * @param string $columns
     * @return array|null
     */
    public function findBySchool(int $schoolId, string $columns = "*"): ?array
    {
        $schoolId = (int)$schoolId;

        $find = $this->find("school_id = :sid", "sid={$schoolId}", $columns)
            ->order("id DESC");

        $list = $find->fetch(true);
        return $list ?: null;
    }

    /**
     * Internal JSON encoder for messages with sane defaults.
     *
     * @param array $messages
     * @return string
     */
    private function encodeMessages(array $messages): string
    {
        // Defensive sanitization: ensure each entry is valid
        $normalized = [];
        foreach ($messages as $msg) {
            $err = self::validateMessage($msg);
            if ($err) {
                // Skip invalid entries silently to avoid breaking saves
                continue;
            }
            // Trim text and limit to a reasonable length to avoid abuse (optional guard)
            $msg["text"] = mb_substr(trim((string)$msg["text"]), 0, 5000);
            $normalized[] = $msg;
        }

        return json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

