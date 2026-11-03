<?php if (!empty($casaData['banners'])): ?><section class="banner"><?php foreach($casaData['banners'] as $banner): ?><img src="<?= casa_h(casa_asset($banner['imagem_banner'],'assets/banner1.png')) ?>" alt="<?= casa_h($banner['titulo_banner']) ?>"><?php endforeach; ?></section><?php else: ?>
<section class="banner">
            <img src="assets/banner1.png" alt="Banner do site Casa do Barista">
            <img src="assets/banner2.png" alt="Banner do site Casa do Barista">
            <img src="assets/banner3.png" alt="Banner do site Casa do Barista">
        </section>
<?php endif; ?>
