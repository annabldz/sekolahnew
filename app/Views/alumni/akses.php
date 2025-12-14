<h3>Kelola Akses Menu untuk Level: <?= esc($group->nama_level) ?></h3>

<form action="<?= site_url('alumni/menu/save') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id_level" value="<?= esc($group->id_level) ?>">
 
    <?php
    function renderMenuTree($menus, $level = 0) {
        foreach ($menus as $menu) {
            echo '<div style="margin-left: ' . ($level * 30) . 'px">';
            echo '<label>';
            echo '<input type="checkbox" name="menus[]" value="' . esc($menu->id_menu) . '" ' .
                 (!empty($menu->has_access) ? 'checked' : '') . '>';
            echo esc($menu->title);
            echo '</label>';
            echo '</div>';

            if (!empty($menu->children)) {
                renderMenuTree($menu->children, $level + 1);
            }
        }
    }

renderMenuTree($menusAkses);
    ?>

    <br>
    <label>
    <input type="checkbox" onclick="toggleAll(this)"> Pilih Semua
</label>
    <button type="submit">Simpan Akses</button>
</form>
<script>
    function toggleAll(source) {
        const checkboxes = document.querySelectorAll('input[name="menus[]"]');
        checkboxes.forEach(cb => cb.checked = source.checked);
    }
</script>