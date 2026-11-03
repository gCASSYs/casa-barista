<?php if (!empty($casaData['produtos'])): ?>
<section class="cardapio wow animate__animated animate__fadeInUp"><header class="parallax-padrao"><h2>CARDÁPIO</h2><h3>Nosso cardápio foi criado para acolher todos os paladares, dos mais clássicos aos exploradores.</h3></header>
<?php if (!empty($casaData['categorias'])): ?><nav class="categorias-cardapio" aria-label="Categorias"><a href="cardapio.php">Todos</a><?php foreach($casaData['categorias'] as $categoria): ?><a href="cardapio.php?categoria=<?= (int)$categoria['id_categoria'] ?>"><?= casa_h($categoria['nome_categoria']) ?></a><?php endforeach; ?></nav><?php endif; ?>
<div class="site card-cardapio"><?php foreach($casaData['produtos'] as $produto): ?><div class="card-flip"><article class="card-flip-miolo"><div class="flip1"><h4><?= casa_h($produto['nome_produto']) ?></h4></div><div class="flip2"><h4><?= casa_h($produto['nome_produto']) ?> <span>R$ <?= number_format((float)$produto['valor_produto'],2,',','.') ?></span></h4><h5><?= casa_h($produto['descricao_curta_produto']) ?></h5></div></article></div><?php endforeach; ?></div></section>
<?php else: ?>
<section class="cardapio wow animate__animated animate__fadeInUp">
            <header class="parallax-padrao">
                <h2>CARDÁPIO</h2>
                <h3>Nosso cardápio foi criado para acolher todos os paladares, dos mais clássicos aos exploradores.</h3>
            </header>

            <div class="site card-cardapio">
                <div class="card-flip">
                    <article class="card-flip-miolo">
                    <div class="flip1">
                        <h4>Espresso Artesanal</h4>
                    </div>
                        <div class="flip2">
                            <h4>Espresso Artesanal <span>R$ 15,35</span></h4>
                            <h5>Café especial da montanha</h5>
                        </div>
                    </artcle>
                </div>

                <div class="card-flip">
                    <article class="card-flip-miolo">
                    <div class="flip1">
                        <h4>Espresso Artesanal</h4>
                    </div>
                        <div class="flip2">
                            <h4>Espresso Artesanal <span>R$ 15,35</span></h4>
                            <h5>Café especial da montanha</h5>
                        </div>
                    </artcle>
                </div>

                <div class="card-flip">
                    <article class="card-flip-miolo">
                    <div class="flip1">
                        <h4>Espresso Artesanal</h4>
                    </div>
                        <div class="flip2">
                            <h4>Espresso Artesanal <span>R$ 15,35</span></h4>
                            <h5>Café especial da montanha</h5>
                        </div>
                    </artcle>
                </div>

                <div class="card-flip">
                    <article class="card-flip-miolo">
                    <div class="flip1">
                        <h4>Espresso Artesanal</h4>
                    </div>
                        <div class="flip2">
                            <h4>Espresso Artesanal <span>R$ 15,35</span></h4>
                            <h5>Café especial da montanha</h5>
                        </div>
                    </artcle>
                </div>

                <div class="card-flip">
                    <article class="card-flip-miolo">
                    <div class="flip1">
                        <h4>Espresso Artesanal</h4>
                    </div>
                        <div class="flip2">
                            <h4>Espresso Artesanal <span>R$ 15,35</span></h4>
                            <h5>Café especial da montanha</h5>
                        </div>
                    </artcle>
                </div>

                <div class="card-flip">
                    <article class="card-flip-miolo">
                    <div class="flip1">
                        <h4>Espresso Artesanal</h4>
                    </div>
                        <div class="flip2">
                            <h4>Espresso Artesanal <span>R$ 15,35</span></h4>
                            <h5>Café especial da montanha</h5>
                        </div>
                    </artcle>
                </div>
            </div>

            <div class="btn-cardapio">
                <a href="#">Veja Mais</a>
            </div>
        </section>
<?php endif; ?>
