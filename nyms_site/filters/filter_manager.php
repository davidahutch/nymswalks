<?php

class filter_manager
{
    public function apply_broadgroups_filter($items, $broadgroups_id_column)
    {
        if (!empty($_SESSION["broadgroups_list"]) &&
            sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList())) {
            $selected_items = array();
            foreach ($items as $item) {
                if (in_array($item[$broadgroups_id_column], $_SESSION["broadgroups_list"])) {
                    $selected_items[] = $item;
                }
            }
            $items = $selected_items;
        }
        return $items;
    }
}