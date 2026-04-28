<?php
    defined('CONTROLE') or die('Acesso direto não permitido');
    function console_log($value) {
        echo '<script>console.log(' . json_encode($value) . ')</script>';
    }


    $api = new ApiConsumer();
    $country = $api->getCountryByName(str_replace(' ', '%20', $_GET['country_name']));
    console_log($country);
    $country = $country[0];

    $currency = array_values($country['currencies'])[0];
    $language = array_values($country['languages'])[0];
?>

<div class="container my-5">

    <a href="?route=home" class="btn btn-outline-secondary mb-4">← Voltar</a>

    <div class="card shadow-lg border-0 rounded-4 overflow-hidden mx-auto" style="max-width: 720px;">
        <div class="position-relative">
            <img src="<?= $country['flags']['png'] ?>" alt="Bandeira de <?= $country['name']['common'] ?>"
                class="w-100 object-fit-cover" style="height: 220px;">
            <div class="position-absolute bottom-0 start-0 w-100 px-4 py-3"
                style="background: linear-gradient(transparent, rgba(0,0,0,0.65));">
                <h1 class="text-white fw-bold mb-0"><?= $country['name']['common'] ?></h1>
                <small class="text-white-50"><?= $country['name']['official'] ?></small>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="row g-3">

                <div class="col-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8f9fa;">
                        <div class="text-muted small mb-1">Capital</div>
                        <div class="fw-semibold"><?= $country['capital'][0] ?></div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8f9fa;">
                        <div class="text-muted small mb-1">Região</div>
                        <div class="fw-semibold"><?= $country['region'] ?> &mdash; <?= $country['subregion'] ?></div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8f9fa;">
                        <div class="text-muted small mb-1">População</div>
                        <div class="fw-semibold"><?= number_format($country['population'], 0, ',', '.') ?> hab.</div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8f9fa;">
                        <div class="text-muted small mb-1">Área</div>
                        <div class="fw-semibold"><?= number_format($country['area'], 0, ',', '.') ?> km²</div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8f9fa;">
                        <div class="text-muted small mb-1">Moeda</div>
                        <div class="fw-semibold"><?= $currency['name'] ?> (<?= $currency['symbol'] ?>)</div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8f9fa;">
                        <div class="text-muted small mb-1">Idioma</div>
                        <div class="fw-semibold"><?= $language ?></div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:#f8f9fa;">
                        <div class="text-muted small mb-1">Fuso horário</div>
                        <div class="fw-semibold"><?= $country['timezones'][0] ?></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>