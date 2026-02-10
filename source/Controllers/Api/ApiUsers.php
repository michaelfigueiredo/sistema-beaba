<?php

namespace Source\Controllers\Api;

use DateTime;
use Source\Models\System\User\ModelUserAddress;
use Source\Models\System\User\ModelUserContacts;
use Source\Support\Thumb;
use Source\Support\Upload;

class ApiUsers extends Api
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * index function
     * Retorna os dados do usuário para a API
     *
     * @return void
     */
    public function index(): void
    {
        $user = $this->user->data();
        unset($user->forget, $user->password, $user->level, $user->customer_id, $user->created_at, $user->updated_at);
        $user->mobile_phone = ((new ModelUserContacts())->findByUser($this->user)->mobile_phone ?? "");

        $photo = ($user->photo ?? null);
        if (!empty($photo)) {
            if (!strpos($user->photo, "ttps://") && !strpos($user->photo, "ttp://")) {
                $user->photo = CONF_URL_BASE . "/" . CONF_UPLOAD_DIR . "/" . $user->photo;
            }
        } else {
            $user->photo = null;
        }
        
        $response["user"] = $user;

        $this->back($response);
        return;
    }

    /**
     * address function
     *
     * @return void
     */
    public function address(): void
    {
        $address = $this->user->address();
        if (!$address) {
            $this->call(
                404,
                "not_found",
                "Endereço não cadastrado"
            )->back();
            return;
        }

        $response["address"] = $address->data();
        unset($response["address"]->created_at);
        unset($response["address"]->updated_at);
        $response["address"]->user_id = $this->user->id;
        $this->back($response);
        return;
    }


    /**
     * update function
     *
     * @param array $data
     * @return void
     */
    public function update(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $genre_list = ["male", "female", "other"];
        if (!empty($data["genre"]) && !in_array($data["genre"], $genre_list)) {
            $this->call(
                400,
                "invalid_data",
                "O gênero informado é inválido"
            )->back();
            return;
        }

        if (!empty($data["datebirth"])) {
            $check = \DateTime::createFromFormat("Y-m-d", $data["datebirth"]);
            if (!$check || $check->format("Y-m-d") != $data["datebirth"]) {
                $this->call(
                    400,
                    "invalid_data",
                    "O formato da data de aniversário é inválido"
                )->back();
                return;
            }
        }

        $this->user->first_name = (!empty($data["first_name"]) ? $data["first_name"] : $this->user->first_name);
        $this->user->last_name = (!empty($data["last_name"]) ? $data["last_name"] : $this->user->last_name);
        $this->user->genre = (!empty($data["genre"]) ? $data["genre"] : $this->user->genre);
        $this->user->email = $this->user->email;
        $this->user->datebirth = (!empty($data["datebirth"]) ? $data["datebirth"] : $this->user->datebirth);
        $this->user->document_type = (!empty($data["document_type"]) ? $data["document_type"] : $this->user->document_type);
        $this->user->document = (!empty($data["document"]) ? $data["document"] : $this->user->document);
        $this->user->profession = (!empty($data["profession"]) ? $data["profession"] : $this->user->profession);

        if (!empty($data["password"]) || !empty($data["password_re"])) {
            if (empty($data["password"]) && empty($data["password_re"])) {
                $this->call(
                    400,
                    "invalid_data",
                    "Você precisa a senha e a confirmação da senha"
                )->back();
                return;
            }

            if (empty($data["password"]) != empty($data["password_re"])) {
                $this->call(
                    400,
                    "invalid_data",
                    "As senhas informadas não conferem"
                )->back();
                return;
            }
        }

        $this->user->password = (!empty($data["password"]) ? $data["password"] : $this->user->password);

        if (!$this->user->save()) {
            $this->call(
                400,
                "invalid_data",
                $this->user->message()->getText()
            )->back();

            return;
        }

        $address = $this->user->address();
        if (empty($address)) {
            $address = new ModelUserAddress();
        }

        if (!empty($data["zip_code"])) {
            $address->user_id = $this->user->id;
            $address->zip_code = (!empty($data["zip_code"])) ? preg_replace("/[^0-9]/", "", $data["zip_code"]) : "";
            $address->street = ($data["street"] ?? "");
            $address->number = ($data["number"] ?? "");
            $address->complement = ($data["complement"] ?? "");
            $address->country = ($data["country"] ?? "");
            $address->state = ($data["state"] ?? "");
            $address->city = ($data["city"] ?? "");
            $address->district = ($data["district"] ?? "");

            if (!$address->save()) {
                $this->call(
                    500,
                    "internal_error",
                    "Ocorreu um erro para salvar o endereço"
                )->back();
            }
        } else {
            if (!empty($address->id)) {
                $address->destroy();
            }
        }

        $contacts = $this->user->contacts();
        if (empty($contacts)) {
            $contacts = new ModelUserContacts();
        }

        if (!empty($data["mobile_phone"])) {
            $contacts->user_id = $this->user->id;
            $contacts->mobile_phone = ($data["mobile_phone"] ?? "");
            if (!$contacts->save()) {
                $this->call(
                    500,
                    "internal_error",
                    "Ocorreu um erro para salvar o contato"
                )->back();
                return;
            }
        } else {
            if (!empty($contacts->id)) {
                $contacts->destroy();
            }
        }


        $this->index();
    }


    /**
     * delete function
     *
     * @return void
     */
    public function delete(): void
    {
        if (empty($this->user)) {
            $this->call(
                404,
                "not_found",
                "Usuário não encontrado"
            )->back();
            return;
        }

        if ($this->user->photo() && file_exists(__DIR__ . "/../../../" . CONF_UPLOAD_DIR . "/{$this->user->photo()}")) {
            unlink(__DIR__ . "/../../../" . CONF_UPLOAD_DIR . "/{$this->user->photo()}");
            (new Thumb())->flush($this->user->photo());
        }

        $this->user->destroy();


        $this->call(
            200,
            "success",
            "Usuário excluído com sucesso"
        )->back();
        return;
    }


    /**
     * photo function
     *
     * @return void
     */
    public function photo(): void
    {

        $request = $this->requestLimit("ApiUsersPhoto", 3, 60);
        if (!$request) {
            $this->call(
                401,
                "Unauthorized",
                "Voce excedeu o limite de 3 requisições por minuto"
            )->back();
            return;
        }

        $photo = (!empty($_FILES["photo"])) ? $_FILES["photo"] : null;
        if (empty($photo)) {
            $this->call(
                400,
                "invalid_data",
                "Você precisa enviar um arquivo em um dos formatos JPG ou PNG"
            )->back();
            return;
        }


        if ($this->user->photo() && file_exists(__DIR__ . "/../../../" . CONF_UPLOAD_DIR . "/{$this->user->photo()}")) {
            unlink(__DIR__ . "/../../../" . CONF_UPLOAD_DIR . "/{$this->user->photo()}");
            (new Thumb())->flush($this->user->photo());
        }

        $upload = new Upload();
        $image = $upload->image($_FILES["photo"], $this->user->fullName(), 600);
        if (!$image) {
            $this->call(
                400,
                "invalid_data",
                $upload->message()->getText()
            )->back();
            return;
        }

        $this->user->photo = $image;
        $this->user->save();
        $this->index();
    }
}
