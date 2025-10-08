<?php 

function Barbeiro (string $foto, string $nome, string $subtitulo, string $botao): void 
{
?>

    <div class="cardBarbeiro">
        <img
            class="fotoBarbeiro"
            src="<?= $foto ?>"
            alt="Barbeiro <?= $nome ?> — <?= $subtitulo ?>" /> <div class="cardConteudo">
            <h3 class="nomeBarbeiro"><?= $nome ?></h3>
            <p class="subtitulo"><?= $subtitulo ?></p>
            <a
             class="botaoCta"
             href="https://wa.me/5599999999999?text=Quero%20agendar%20com%20Jo%C3%A3o"
            target="_blank"><?=$botao?>
            </a>
         </div>
    </div>

<?php 
}
?>