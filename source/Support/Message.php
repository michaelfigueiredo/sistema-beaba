<?php

namespace Source\Support;

use Source\Core\Session;

/**
 * INSHOCK | Class Message
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Support
 */

class Message
{
    /** @var string */
    private $text;

    /** @var string */
    private $type;

    /** @var string */
    private $before;

    /** @var string */
    private $after;

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->render();
    }

    /**
     * getText
     * 
     * @return string
     */
    public function getText(): ?string
    {
        return $this->before . $this->text . $this->after;
    }

    /**
     * getType
     * 
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * before
     * 
     * @param string $text
     * @return Message
     */
    public function before(string $text): Message
    {
        $this->before = $text;
        return $this;
    }

    /**
     * after
     * 
     * @param string $text
     * @return Message
     */
    public function after(string $text): Message
    {
        $this->after = $text;
        return $this;
    }

    /**
     * info
     * 
     * @param string $message
     * @return Message
     */
    public function info(string $message, bool $html = false): Message
    {
        $this->type = "alert-primary";
        if ($html) {
            $this->text = $message;
        } else {
            $this->text = $this->filter($message);
        }
        return $this;
    }

    /**
     * success
     * 
     * @param string $message
     * @return Message
     */
    public function success(string $message, bool $html = false): Message
    {
        $this->type = "alert-success";
        if ($html) {
            $this->text = $message;
        } else {
            $this->text = $this->filter($message);
        }
        return $this;
    }

    /**
     * warning
     * 
     * @param string $message
     * @return Message
     */
    public function warning(string $message, bool $html = false): Message
    {
        $this->type = "alert-warning";
        if ($html) {
            $this->text = $message;
        } else {
            $this->text = $this->filter($message);
        }
        return $this;
    }

    /**
     * error
     * 
     * @param string $message
     * @return Message
     */
    public function error(string $message, bool $html = false): Message
    {
        $this->type = "alert-danger";
        if ($html) {
            $this->text = $message;
        } else {
            $this->text = $this->filter($message);
        }
        return $this;
    }

    /**
     * render
     * 
     * @return string
     */
    public function render(): string
    {
        return "<div class='alert {$this->getType()} mb-3 mt-3'>{$this->getText()}</div>";
    }

    /**
     * json
     * 
     * @return string
     */
    public function json(): string
    {
        return json_encode(["error" => $this->getText()]);
    }


    /**
     * flash
     * O método flash interage com a Classe Session
     * Na classe Message a mensagem flash é armazenada na sessão
     * Na classe Session ela é removia e retornada 
     *
     * @return void
     */
    public function flash(): void
    {
        (new Session())->set("flash", $this);
    }

    /**
     * notice function
     * O método notice interage com a Classe Session
     * Na classe Message a mensagem flash é armazenada na sessão
     * Na classe Session ela é removia e retornada 
     *
     * @return void
     */
    public function notice(): void
    {
        (new Session())->set("notice", $this);
    }

    /**
     * filter
     * 
     * @param string $message
     * @return string
     */
    private function filter(string $message): string
    {
        return filter_var($message, FILTER_SANITIZE_SPECIAL_CHARS);
    }
}
