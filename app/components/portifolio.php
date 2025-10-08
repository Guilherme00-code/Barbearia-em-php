<?php
function Portifolio (string $fotoAntes, string $fotoDepois, string $descricao): void 
{

?>
  <div class="portfolioItem">
                    <div class="comparador">
                        <div class="imgWrap antes">
                            <img
                                src="<?= $fotoAntes ?>"
                                alt="Antes: corte masculino antes do fade médio." />
                            <span class="etiqueta">Antes</span>
                        </div>
                        <div class="imgWrap depois">
                            <img
                                src="<?= $fotoDepois ?>"
                                alt="Depois: corte masculino com fade médio finalizado." />
                            <span class="etiqueta">Depois</span>
                        </div>
                    </div>
                    <figcaption class="portfolioLegenda">
                       <?= $descricao ?>
                    </figcaption>
                </div>

<?php } 



