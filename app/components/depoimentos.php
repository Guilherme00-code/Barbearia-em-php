<?php
function Depoimentos (string $foto, string $nome, string $plataforma, string $avaliação, string $depoimento ): void 
{

?>
  <div class="depoCard">
                    <div class="depoAutor">
                        <img class="depoAvatar" src="<?= $foto ?>" alt="" />
                        <div class="depoAssinatura">
                            <strong><?= $nome ?></strong>
                            <span><?= $plataforma ?></span>
                        </div>
                    </div>
                    <div class="depoEstrelas" role="img"><?= $avaliação ?></div>
                    <p class="depoFrase">
                        <?= $depoimento ?>
                    </p>
                </div>

<?php } 