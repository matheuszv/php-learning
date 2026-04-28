<?php
    defined('CONTROLE') or die('Acesso direto não permitido');

    $api = new ApiConsumer();
    $countries = $api->getCountryByLanguage('portuguese');
?>

<div class="hero-section bg-primary text-white py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-3">Todos os Países que Falam Português</h1>
                <p class="lead mb-4">Explore uma lista completa de países onde o português é uma língua oficial. Selecione um país para descobrir mais detalhes sobre ele.</p>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h5 class="card-title text-center mb-4">📋 Lista de Países</h5>
                    <form>
                        <div class="mb-3">
                            <label for="select_country" class="form-label fw-semibold">Selecione um País:</label>
                            <select id="select_country" class="form-select form-select-lg" aria-label="Selecionar país">
                                <option value="" selected>Escolha um país da lista</option>
                                <?php foreach($countries as $country) : ?>
                                    <option value="<?= htmlspecialchars($country) ?>"><?= htmlspecialchars($country) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="text-center">
                            <small class="text-muted">Ao selecionar, você será redirecionado para a página de detalhes do país.</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select_country = document.querySelector("#select_country");
        select_country.addEventListener('change', () => {
            const country = select_country.value;
            if (country) {
                window.location.href = `?route=country&country_name=${encodeURIComponent(country)}`;
            }
        });
    });
</script>
