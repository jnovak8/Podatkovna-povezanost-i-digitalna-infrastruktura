<?php
$automobiliJson = '[
    {
        "marka": "Volkswagen",
        "model": "Golf",
        "godina": 2020,
        "boja": "crna",
        "cijena": 18500
    },
    {
        "marka": "BMW",
        "model": "320d",
        "godina": 2021,
        "boja": "bijela",
        "cijena": 24500
    },
    {
        "marka": "Audi",
        "model": "A4",
        "godina": 2019,
        "boja": "siva",
        "cijena": 21900
    },
    {
        "marka": "Renault",
        "model": "Clio",
        "godina": 2018,
        "boja": "plava",
        "cijena": 11900
    },
    {
        "marka": "Mercedes",
        "model": "C 220",
        "godina": 2022,
        "boja": "srebrna",
        "cijena": 28900
    }
]';

$automobili = json_decode($automobiliJson, true);
?>

<style>
.auto-kartica {
    border: 1px solid #ccc;
    padding: 15px;
    margin: 10px 0;
    border-radius: 8px;
    background-color: #f9f9f9;
}

.auto-skupi {
    border: 2px solid #d62828;
    background-color: #fff1f1;
}
</style>

<h2>Popis automobila</h2>

<?php foreach ($automobili as $auto): ?>
    <div class="auto-kartica <?php echo ($auto['cijena'] > 20000) ? 'auto-skupi' : ''; ?>">
        <h3><?php echo $auto['marka'] . ' ' . $auto['model']; ?></h3>
        <p><strong>Godina:</strong> <?php echo $auto['godina']; ?></p>
        <p><strong>Boja:</strong> <?php echo $auto['boja']; ?></p>
        <p><strong>Cijena:</strong> <?php echo $auto['cijena']; ?> EUR</p>
    </div>
<?php endforeach; ?>