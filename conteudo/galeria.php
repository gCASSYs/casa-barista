<?php if (!empty($casaData['galeria'])): ?><section class="galeria wow animate__animated animate__fadeInUp"><header class="parallax-padrao"><h2>Galeria</h2><h3>Momentos que traduzem nosso propósito.</h3></header><div class="itens-galeria"><?php foreach($casaData['galeria'] as $foto): ?><img src="<?= casa_h(casa_asset($foto['imagem_galeria'],'assets/galeria1.jpg')) ?>" alt="<?= casa_h($foto['nome_galeria']) ?>"><?php endforeach; ?></div></section><?php else: ?>
<section class="galeria wow animate__animated animate__fadeInUp">
            <header class="parallax-padrao">
                <h2>Galeria</h2>
                <h3>Momentos que traduzem nosso propósito.</h3>
            </header>
            <div class="itens-galeria">
                <img src="assets/galeria1.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria2.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria3.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria4.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria5.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria6.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria1.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria2.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria3.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria4.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria5.jpg" alt="Imagem da Galeria do Casa do Barista">
                <img src="assets/galeria6.jpg" alt="Imagem da Galeria do Casa do Barista">
            </div>
        </section>
<?php endif; ?>
