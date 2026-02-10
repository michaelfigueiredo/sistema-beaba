<div class="form-group mb-2">

    <?php if (!empty($message)) : ?>
        <div class="col-12 mb-3 mt-3">
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <form class="auth_form" id="form-register" action="<?= url("/cadastro"); ?>" method="POST">
        <?= csrf_input(); ?>
        <div class="row">
            <label class="col-xl-12 mb-3">
                <div class="mb-1"><span class="icon-user">Nome Completo*:</span></div>
                <input class="form-control" type="text" name="full_name" placeholder="Ex. João da Silva" required />
            </label>
            <label class="col-xl-12 mb-3">
                <div class="mb-1"><span class="icon-envelope">Email*:</span></div>
                <input class="form-control" type="email" name="email" placeholder="Informe aqui seu melhor e-mail" required />
            </label>
            <label class="col-xl-12 mb-3">
                <div class="mb-1"><span class="icon-envelope">Whatsapp*:</span></div>
                <input class="form-control" type="mobile_phone" name="mobile_phone" placeholder="Informe aqui seu whatsapp" required />
            </label>
            
            <div class="col-xl-12 text-center mb-2 mt-2">
                <a class="btn btn-secondary w-100 mask-cel" id="btn-register">Fazer Registro</a>
            </div>

            <div class="col-xl-12 text-center mb-4 mt-2 d-none" id="recovery-register">

                <a class="btn btn-secondary w-100 mb-1 mask-cel" id="btn-recovery-register">Recuperar registro</a>

                <div class="d-none" id="recovery-code">
                    <div class="mb-1">
                        <span class="icon-lock">Código de verificação*:</span>
                    </div>
                    <input class="form-control mb-1" type="text" name="code" placeholder="Código de verificação:" />
                    <a class="btn btn-secondary w-100 mask-cel" id="btn-send-code">Enviar código</a>
                    <small class="dark">Ao clicar nesse botão nosso sistema vai enviar um código para o seu e-mail, copie e cole no campo informado para continuar.</small>
                </div>
            </div>

            <div class="col-xl-12">
                <small class="dark">Ao criar uma conta você declara que esta ciente e concorda com os <a href="<?= url("/termos-de-uso"); ?>">termos de uso e política de privacidade</a>.</small>
            </div>
        </div>

    </form>

</div>