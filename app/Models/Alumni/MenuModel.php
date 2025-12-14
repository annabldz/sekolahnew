<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table            = 'alumni_menu';
    protected $primaryKey       = 'id_menu';
    protected $allowedFields    = ['title', 'link', 'icon', 'parent_id', 'is_have_child'];
    protected $returnType       = 'object';

    // Get detail group
    public function getGroup($id_group)
    {
        return $this->db->table('alumni_level')
                        ->where('id_level', $id_group)
                        ->get()
                        ->getRow();
    }

    // Get menu + akses hak akses dari privileges
   public function getMenusWithAccess($id_group)
{
    $query = $this->db->query("
        SELECT 
            alumni_menu.*,
            alumni_privileges.can_view,
            alumni_privileges.can_edit,
            alumni_privileges.can_delete,
            alumni_privileges.can_input
        FROM 
            alumni_menu
        LEFT JOIN 
            alumni_privileges ON alumni_menu.id_menu = alumni_privileges.id_menu 
            AND alumni_privileges.id_group = ?
        ORDER BY 
            alumni_menu.parent_id, alumni_menu.id_menu
    ", [$id_group]);

    return $query ? $query->getResult() : [];
}


    // Ambil child menu berdasarkan parent_id
    public function getChildMenus($parent_id)
    {
        return $this->db->table('alumni_menu')
                        ->select('title, link')
                        ->where('parent_id', $parent_id)
                        ->get()
                        ->getResult();
    }

    // Ambil semua menu berdasarkan grup (dengan struktur anak-anak jika ada)
    public function getMenusByGroup($level, $id_jabatan = null)
    {
        $builder = $this->db->table('alumni_menu')
            ->select('alumni_menu.id_menu, alumni_menu.title, alumni_menu.link, alumni_menu.icon, alumni_menu.is_have_child, alumni_menu.parent_id')
            ->join('alumni_privileges', 'alumni_menu.id_menu = alumni_privileges.id_menu')
            ->where('alumni_privileges.id_level', $level);

        if ($id_jabatan !== null) {
            $builder->where('alumni_privileges.id_jabatan', $id_jabatan);
        }

        $menus = $builder->get()->getResult();

        $menu_tree = [];

        foreach ($menus as $menu) {
            if ($menu->parent_id == 0) {
                $children = array_filter($menus, function ($submenu) use ($menu) {
                    return $submenu->parent_id == $menu->id_menu;
                });

                $menu->children = array_values($children);
                $menu_tree[] = $menu;
            }
        }

        return $menu_tree;
    }

    public function getJabatanByLevel($level)
    {
        $result = $this->db->table('alumni_privileges')
            ->select('id_jabatan')
            ->where('id_level', $level)
            ->limit(1)
            ->get()
            ->getRow();

        return $result ? $result->id_jabatan : null;
    }

    public function getJabatan($id_jabatan)
    {
        return $this->db->table('alumni_jabatan')
                        ->where('id_jabatan', $id_jabatan)
                        ->get()
                        ->getRow();
    }

    public function getJabatanFromPrivileges($id_level, $id_jabatan = null)
    {
        $builder = $this->db->table('alumni_privileges')
            ->select('alumni_jabatan.id_jabatan, alumni_jabatan.nama_jabatan')
            ->join('alumni_jabatan', 'alumni_jabatan.id_jabatan = alumni_privileges.id_jabatan')
            ->where('alumni_privileges.id_level', $id_level);

        if ($id_jabatan !== null) {
            $builder->where('alumni_privileges.id_jabatan', $id_jabatan);
        }

        return $builder->get()->getRow();
    }
public function getStructuredMenusWithAccess($id_level, $id_jabatan = null)
{
    $params = [$id_level];
    $whereJabatan = "";

    if ($id_jabatan !== null) {
        $whereJabatan = "AND alumni_privileges.id_jabatan = ?";
        $params[] = $id_jabatan;
    } else {
        $whereJabatan = "AND alumni_privileges.id_jabatan IS NULL";
    }

    $sql = "
        SELECT 
            alumni_menu.id_menu,
            alumni_menu.title,
            alumni_menu.parent_id,
            alumni_menu.link,
            alumni_menu.icon,
            alumni_menu.is_have_child,
            IF(alumni_privileges.id_menu IS NULL, 0, 1) AS has_access
        FROM 
            alumni_menu
        LEFT JOIN 
            alumni_privileges 
            ON alumni_menu.id_menu = alumni_privileges.id_menu
            AND alumni_privileges.id_level = ?
            $whereJabatan
        ORDER BY 
            alumni_menu.id_menu ASC
    ";

    $query = $this->db->query($sql, $params);
    $menus = $query->getResult();

    // Step 1: Mapping semua menu berdasarkan ID
    $menuMap = [];
    foreach ($menus as $menu) {
        $menu->children = []; // Siapkan children array
        $menuMap[$menu->id_menu] = $menu;
    }

    // Step 2: Susun struktur parent-child
    $tree = [];
    foreach ($menuMap as $id => $menu) {
        if ($menu->parent_id != 0 && isset($menuMap[$menu->parent_id])) {
            $menuMap[$menu->parent_id]->children[] = $menu;
        } else {
            $tree[] = $menu; // Ini root menu
        }
    }

    return $tree;
}


}
