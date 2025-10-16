<?php

function Avaliacao(string $foto, string $nome, string $rede, string $depoimento, string $frasedepoimento)

{
?>
    <div class="depoCard">
        <div class="depoAutor">
            <img class="depoAvatar" src="<?= $foto ?>" alt="" />
            <div class="depoAssinatura">
                <strong><?= $nome ?></strong>
                <span><?= $rede ?></span>
            </div>
        </div>
        <div class="depoEstrelas" role="img"><?= $depoimento ?></div>
        <p class="depoFrase">
            <?= $frasedepoimento ?>
        </p>
    </div>

<?php }
?>