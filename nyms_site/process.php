<?php

include "../filters/filter_factory.php";

//$mysqli = new mysqli('localhost', 'root', '', 'walkie');
$mysqli = new mysqli('db5017888535.hosting-data.io', 'dbu5511399', 'A>2YV4nCN=;Jmzt', 'dbs14249711') or die(mysqli_connect_error($mysqli));

$page = 1;
$from_date = null;
$to_date = null;
$order_by = "";
$order = "";
$total_records = 0;

if (isset($_GET['broadgroup_id'])) {
    $_SESSION["broadgroup_id"] = $_GET['broadgroup_id'];
}
if (isset($_GET['walk_id'])) {
    $_SESSION['walk_id'] = $_GET['walk_id'];
}
if (isset($_GET['park_id'])) {
    $_SESSION['park_id'] = $_GET['park_id'];
}
if (isset($_GET['mushroom_id'])) {
    $_SESSION['mushroom_id'] = $_GET['mushroom_id'];
}
if (isset($_POST['all_parks'])) {
    $_SESSION["all_parks"] = $_POST['all_parks'];
    if ($_POST['all_parks'] == 0) {
        $_SESSION["parks_list"] = array();
    }
}
if (isset($_POST['nyc_parks'])) {
    $_SESSION["nyc_parks"] = $_POST['nyc_parks'];
}
if (isset($_POST['non_nyc_parks'])) {
    $_SESSION["non_nyc_parks"] = $_POST['non_nyc_parks'];
}
if (isset($_POST['exclude_rv_parks'])) {
    $_SESSION["exclude_rv_parks"] = $_POST['exclude_rv_parks'];
}
if (isset($_POST['selected_parks'])) {
    $_SESSION["parks_list"] = $_POST['selected_parks'];
} else {
    if (!isset($_SESSION["parks_list"])) {
        $_SESSION["parks_list"] = array();
        foreach (getAllParksList() as $park) {
            $_SESSION["parks_list"][] = $park['id'];
        }
        $_SESSION["all_parks"] = true;
        $_SESSION["exclude_rv_parks"] = false;
    }
}
if (isset($_POST['exclude_small_walks'])) {
    $_SESSION["exclude_small_walks"] = $_POST['exclude_small_walks'];
}
if (isset($_POST['selected_broadgroups'])) {
    $_SESSION["broadgroups_list"] = $_POST['selected_broadgroups'];
    if (sizeof($_SESSION["broadgroups_list"]) == sizeof(getAllBroadGroupsList())) {
        $_SESSION["all_broadgroups"] = true;
    } else {
        unset($_SESSION["all_broadgroups"]);
    }
} else {
    if (!isset($_SESSION["broadgroups_list"])) {
        $_SESSION["broadgroups_list"] = array();
        foreach (getAllBroadGroupsList() as $broadgroup) {
            $_SESSION["broadgroups_list"][] = $broadgroup['id'];
        }
        $_SESSION["all_broadgroups"] = true;
    }
}
if (isset($_POST["from_date"])) {
    $_SESSION["from_date"] = $_POST["from_date"];
    $_SESSION["to_date"] = $_POST["to_date"];
    $_SESSION["date_filter_applied"] = true;
}
if (isset($_POST['reset_dates'])) {
    $_SESSION["from_date"] = date("Y-m-d");
    $_SESSION["to_date"] = date("Y-m-d");
    unset($_SESSION["date_filter_applied"]);
}
if (isset($_POST["from_year"])) {
    $from_year = $_POST["from_year"];
    $to_year = $_POST["to_year"];
    if ($to_year < $from_year) {
        $to_year = $from_year;
    }
    $_SESSION["from_year"] = $from_year;
    $_SESSION["to_year"] = $to_year;
    $_SESSION["year_filter_applied"] = true;
}
if (isset($_POST['reset_years'])) {
    $_SESSION["from_year"] = "2009";
    $_SESSION["to_year"] = date("Y");
    unset($_SESSION["year_filter_applied"]);
}
if (isset($_POST['all_months'])) {
    $_SESSION["all_months"] = $_POST['all_months'];
    if ($_POST['all_months'] == 0) {
        $_SESSION["months_list"] = array();
    }
}
if (isset($_POST['selected_months'])) {
    $_SESSION["months_list"] = $_POST['selected_months'];
} else {
    if (!isset($_SESSION["months_list"])) {
        $_SESSION["months_list"] = array();
        for ($i = 0; $i < 12; $i++) {
            $_SESSION["months_list"][] = $i;
        }
        $_SESSION["all_months"] = true;
    }
}
if (isset($_POST["mushroom_selection"])) {
    $mushroom_selection = $_POST["mushroom_selection"];
    if (!isset($_SESSION['mushrooms_list'])) {
        $_SESSION['mushrooms_list'] = array();
    }
    if (!in_array($mushroom_selection, $_SESSION['mushrooms_list'])) {
        $_SESSION['mushrooms_list'][] = $mushroom_selection;
    }
    asort($_SESSION['mushrooms_list']);
}
if (isset($_POST['reset_mushrooms'])) {
    $_SESSION["mushrooms_list"] = array();
}
if (isset($_POST["text_filter"])) {
    $text_filter = $_POST["text_filter"];
    if ($text_filter != "enter text") {
        if (!isset($_SESSION["text_filter_list"])) {
            $_SESSION["text_filter_list"] = array();
        }
        if (!in_array($text_filter, $_SESSION["text_filter_list"])) {
            $_SESSION["text_filter_list"][] = $text_filter;
        }
        asort($_SESSION["text_filter_list"]);
    }
}
if (isset($_POST['reset_text_filter'])) {
    $_SESSION["text_filter_list"] = $_POST["text_filter_list"];
}
if (isset($_POST['seasonal_data_type'])) {
    $_SESSION['seasonal_data_type'] = $_POST['seasonal_data_type'];
}
if (isset($_POST['time_data_period_years'])) {
    $_SESSION["time_data_period_years"] = $_POST['time_data_period_years'];
}
if (isset($_POST['time_data_period_months'])) {
    $_SESSION["time_data_period_months"] = $_POST['time_data_period_months'];
}
if (isset($_POST['period_start_month'])) {
    $_SESSION['period_start_month'] = $_POST['period_start_month'];
}
if (isset($_POST['sp_entries_display'])) {
    $_SESSION['sp_entries_display'] = $_POST['sp_entries_display'];
}
if (isset($_POST['obs_count_display'])) {
    $_SESSION['obs_count_display'] = $_POST['obs_count_display'];
}
if (isset($_POST['parks_set_type'])) {
    $_SESSION['parks_set_type'] = $_POST['parks_set_type'];
}

if (isset($_POST['rows_per_page'])) {
    $_SESSION['rows_per_page'] = $_POST['rows_per_page'];
}

function getAllParksList()
{
    global $mysqli;
    if (!isset($_SESSION['all_parks_list'])) {
        $_SESSION['nyc_parks'] = array();
        $_SESSION['non_nyc_parks'] = array();
        $all_parks_list = array();
        $parks = $mysqli->query("SELECT p.parkID, p.ParkName, p.City, w.WalkID,
            COUNT(DISTINCT w.WalkID) AS WalkCount
            FROM parks AS p 
            LEFT JOIN walks AS w ON w.parkID = p.parkID
            GROUP BY p.parkID
            ORDER BY p.ParkName");
        while ($row = $parks->fetch_array()) {
            $park = array();
            $park["id"] = $row["parkID"];
            $park["name"] = $row["ParkName"];
            $park["type"] = $row["City"] == "New York" ? "nyc" : "non_nyc";
            if ($park["type"] == "nyc") {
                $_SESSION['nyc_parks'][] = $park;
            } elseif ($park["type"] == "non_nyc") {
                $_SESSION['non_nyc_parks'][] = $park;
            }
            if ((int)$row['WalkCount'] < 10) {
                $park["type"] .= "_rv";
            }
            $all_parks_list[] = $park;
        }
        $_SESSION['all_parks_list'] = $all_parks_list;
        return $all_parks_list;
    }
    return $_SESSION['all_parks_list'];
}

function getAllBroadGroupsList()
{
    global $mysqli;
    if (!isset($_SESSION['all_broadgroups_list'])) {
        $all_broadgroups_list = array();
        $_SESSION["broadgroups_list"] = array();
        $groups = $mysqli->query("SELECT b.BroadGroupID, b.BroadGroupName 
            FROM broadgroups AS b ORDER BY b.BroadGroupName");
        while ($row = $groups->fetch_array()) {
            $group = array();
            $group["id"] = $row["BroadGroupID"];
            $group["name"] = $row["BroadGroupName"];
            $all_broadgroups_list [] = $group;
            $_SESSION["broadgroups_list"][] = $row["BroadGroupID"];
        }
        $_SESSION['all_broadgroups_list'] = $all_broadgroups_list;
        return $all_broadgroups_list;
    }
    return $_SESSION['all_broadgroups_list'];
}

function getAllMonthsList()
{
    if (!isset($_SESSION['all_months_list'])) {
        $all_months_list = array();
        for ($i = 1; $i <= 12; $i++) {
            $dateObj = DateTime::createFromFormat('!m', $i);
            $monthName = $dateObj->format('F');
            $month = array();
            $month["id"] = $i;
            $month["name"] = $monthName;
            $all_months_list [] = $month;
        }
        $_SESSION["all_months_list"] = $all_months_list;
    }
    return $_SESSION['all_months_list'];
}

function getAllMushroomsList()
{
    global $mysqli;
    if (!isset($_SESSION['all_mushrooms_list'])) {
        $all_mushrooms_list = array();
        $mushrooms = $mysqli->query("SELECT m.MushroomID, m.Genus, m.Species, m.BroadGroupID
            FROM mushroom AS m ORDER BY m.Genus, m.Species ");
        while ($row = $mushrooms->fetch_array()) {
            $mushroom = array();
            $mushroom["id"] = $row["MushroomID"];
            $mushroom["name"] = $row["Genus"] . " " . $row["Species"];
            $mushroom["BroadGroupID"] = $row["BroadGroupID"];
            $all_mushrooms_list [] = $mushroom;
        }
        $_SESSION['all_mushrooms_list'] = $all_mushrooms_list;
        return $all_mushrooms_list;
    }
    return $_SESSION['all_mushrooms_list'];
}

function getFilteredMushroomsList()
{
    $mushrooms_list = getAllMushroomsList();
    if (!empty($_SESSION["broadgroups_list"]) &&
        sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList())) {
        $filtered_mushrooms_list = array();
        foreach ($mushrooms_list as $mushroom) {
            if (in_array($mushroom["BroadGroupID"], $_SESSION["broadgroups_list"])) {
                $filtered_mushrooms_list[] = $mushroom;
            }
        }
        $mushrooms_list = $filtered_mushrooms_list;
    }
    return $mushrooms_list;
}

function getListString($items, $searchable_list, $truncate)
{
    $list_str = "";
    foreach ($items as $item) {
        $list_str .= getItemName($item, $searchable_list) . ", ";
    }
    $list_str = substr($list_str, 0, -2);

    if ($truncate && strlen($list_str) > 50) {
        $list_str = substr($list_str, 0, 50) . "...";
    }
    return $list_str;
}

function getItemName($item_id, $searchable_list)
{
    if ($searchable_list == null) {
        return $item_id;
    }
    foreach ($searchable_list as $row) {
        if ($row["id"] == $item_id) {
            return trim($row["name"]);
        }
    }
    return "! missing name for item " . $item_id . "!";
}

function update_parameters($updates)
{
    $params_array = $_GET;
    foreach ($updates as $update_key => $update_value) {
        if ($update_value == null) {
            unset($params_array[$update_key]);
        } else {
            $params_array[$update_key] = $update_value;
        }
    }
    $sorted_params = array();

    if (isset($params_array['perspective'])) {
        $sorted_params['perspective'] = $params_array['perspective'];
    }
    if (isset($params_array['park_id'])) {
        $sorted_params['park_id'] = $params_array['park_id'];
    }
    if (isset($params_array['walk_id'])) {
        $sorted_params['walk_id'] = $params_array['walk_id'];
    }
    if (isset($params_array['observation_id'])) {
        $sorted_params['observation_id'] = $params_array['observation_id'];
    }
    if (isset($params_array['mushroom_id'])) {
        $sorted_params['mushroom_id'] = $params_array['mushroom_id'];
    }
    if (isset($params_array['broadgroup_id'])) {
        $sorted_params['broadgroup_id'] = $params_array['broadgroup_id'];
    }
    if (isset($params_array['order_by'])) {
        $sorted_params['order_by'] = $params_array['order_by'];
    }
    if (isset($params_array['order'])) {
        $sorted_params['order'] = $params_array['order'];
    }
    if (isset($params_array['page'])) {
        $sorted_params['page'] = $params_array['page'];
    }

    return http_build_query($sorted_params, '', null);
}

/**** page builder functions   ************************************************************************************/
function add_document_head($title)
{
    ?>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" type="text/css" href="/nymswalks/css/nymswalks.css"/>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"
                integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <script src="/nymswalks/scripts/nymswalks.js"></script>
        <title><?php echo $title ?></title>
    </head>
    <body style="height: 100%">
    <?php
}

function add_page_header($title)
{
    ?>
    <nav class="nyms_nav">
        <div class="nyms_nav_row">
        </div>
        <div class="container-fluid" style="background-color:#edd883">
            <h4><?php echo $title ?></h4>
        </div>
        <div class="nyms_nav_row">
        </div>
    </nav>
    <?php
}

function addSideNav($filters, $settings)
{
    $tables = array(
        'broad groups' => 'broadgroups',
        'observations' => 'observations',
        'parks' => 'parks',
        'species' => 'mushrooms',
        'walks' => 'walks'
    );

    $multiperspectives = array('park', 'parks', 'mushroom', 'mushrooms', 'broadgroup', 'broadgroups',);

    $perspectives = array(
        'overview' => 'overview',
        'time series observations' => 'tseriesdata',
        'seasonal observations' => 'seasonaldata');

    $request = "{$_SERVER['REQUEST_URI']}";
    $pagename = explode("/", $request)[3];
    $sel_table = substr($pagename, 0, strpos($pagename, ".php"));

    $table_options = array();

    if (empty($sel_table)) {
        $sel_table = "observations";
    }

    if (!in_array($sel_table, $tables)) {
        $key = (isset($_SESSION['page_description'])) ? $_SESSION['page_description'] : $sel_table;
        $table_options[$key] = $sel_table;
    }

    if (!in_array(explode(": ", $sel_table)[0], $multiperspectives)) {
        $perspectives = array('overview' => 'overview');
    }

    foreach (array_keys($tables) as $table) {
        $table_options[$table] = $tables[$table];
    }
    ?>
    <div class="nyms_sidebar">
        <form method="post">
            <div class="nyms_form_group">
                <br>
                <label>table / perspective:</label>
                <select class="nyms_select" name='view_table' id='view_table'>
                    <?php foreach ($table_options as $key => $value) {
                        if ($value == $sel_table) { ?>
                            <option value="<?php echo $value ?>"
                                    selected="selected"><?php echo $key ?></option>';
                        <?php } else { ?>
                            <option value="<?php echo $value ?>"><?php echo $key ?></option>';
                        <?php }
                    } ?>
                </select>
            </div>
            <div class="nyms_form_group">
                <input type=hidden name="current_perspective" id="current_perspective"
                       value= <?php echo getPerspective(); ?>>
                <select class="nyms_select" name='view_perspective' id='view_perspective' value='view_perspective'>
                    <?php foreach ($perspectives as $key => $value) {
                        if ($value == $_SESSION['perspective']) { ?>
                            <option value="<?php echo $value ?>"
                                    selected="selected"><?php echo $key ?></option>';
                        <?php } else { ?>
                            <option value="<?php echo $value ?>"><?php echo $key ?></option>';
                        <?php }
                    } ?>
                </select>
            </div>
            <input type="hidden" id="current_table" name="current_table" value='<?php echo $sel_table ?>'>
            <button class="nyms_sidebar_link" type="reset" id="update_view_button" name="update_view_button"
                    onclick="update_view()">update view
            </button>
        </form>
        <?php

        if (!empty($filters)) {
            ?>
            <div class="nyms_sidenav_divider"></div>
            <label>filters:</label>
            <?php
            foreach ($filters as $item) {
                if ($item == 'filter_parks') {
                    show_parks_filter();
                }
                if ($item == 'filter_dates') {
                    show_dates_filter();
                }
                if ($item == 'filter_months') {
                    show_months_filter();
                }
                if ($item == 'filter_mushrooms') {
                    show_mushroom_filter();
                }
                if ($item == 'filter_broadgroups') {
                    show_broadgroups_filter();
                }
                if ($item == 'filter_text') {
                    show_text_filter();
                }
                if ($item == 'filter_walks') {
                    show_walks_filter();
                }
                if ($item == 'filter_years') {
                    show_years_filter();
                }
                if ($item == 'filter_sp_entries') {
                    show_sp_entries_filter();
                }
                if ($item == 'filter_obs_count') {
                    show_obs_count_filter();
                }
                if ($item == 'filter_parks_set_type') {
                    show_parks_set_filter();
                }
            }
            ?>
            <form method="POST">
                <div class="nyms_form_group">
                    <button class="nyms_sidebar_link" name="clear_filters" value="clear_filters" type="submit"
                            onclick="showLoadingMessage()">clear filters
                    </button>
                </div>
            </form>
            <?php
        }
        if (!empty($settings)) {
            ?>
            <div class="nyms_sidenav_divider"></div>
            <label>settings:</label>
            <form method="post">
                <?php
                foreach ($settings as $item) {
                    if ($item == 'page_size') {
                        showPageSizeEditor();
                    }
                    if ($item == 'time_data_period_years') {
                        showYearsPeriodSettingsEditor();
                    }
                    if ($item == 'time_data_period_months') {
                        showMonthsPeriodSettingsEditor();
                    }
                } ?>
                <button class="nyms_sidebar_link" type="submit" onclick="showLoadingMessage()">apply</button>
            </form>
            <?php
        }
        if ($request != "/nymswalks/index.php") { ?>
            <div class="nyms_sidenav_divider"></div>
            <a style="padding-left: 5px;" href="https://printspace.nyc/nymswalks/index.php">home</a>
        <?php } ?>
    </div>
    <?php
}

function getPerspective()
{
    $params = explode("&", "{$_SERVER['QUERY_STRING']}");
    foreach ($params as $param) {
        if (str_contains($param, 'perspective')) {
            $perspective = explode("=", $param)[1];
            $_SESSION['perspective'] = $perspective;
            return $perspective;
        }
    }
    return "none";
}

function add_overlays()
{
    ?>
    <div id="loading-overlay" class="loading-overlay">
        <div id="loading-message" class="loading-message">
            <div class="spinner"></div>
            <p></p>loading records...</p>
        </div>
    </div>
    <?php
}

function addScripts()
{
    ?>

    <?php
}

function get_table_description($table_name, $is_filtered, $items)
{
    global $total_records;
    global $page;
    $rows_per_page = getRowsPerPage();;
    $title = "";
    if (!empty($table_name)) {
        $title = $table_name . ", ";
    }
    $title .= $is_filtered ? "Filtered " : "";
    $title .= $items . " ";
    if ($total_records == 0) {
        $title .= ": no results found";
    } else {
        $start_page = (($page - 1) * $rows_per_page + 1);
        $end_page = (min((($page - 1) * $rows_per_page + $rows_per_page), $total_records));
        $title .= $start_page . " to " . $end_page . " of " . ($total_records);
    }
    return $title;
}

function add_pagination($php_page)
{
    $rows_per_page = getRowsPerPage();
    global $page;
    global $total_records;

    if (ceil($total_records / $rows_per_page) > 0) { ?>

        <ul class="pagination">
            <?php
            $updates = array();
            $updates['perspective'] = $_SESSION['perspective'];

            foreach ($_GET as $key => $value) {
                $updates[$key] = $value;
            }

            $updates['page'] = 1;
            build_pagination_link($php_page, $updates, 'first');

            if ($page > 1):
                $updates['page'] = $page - 1;
                build_pagination_link($php_page, $updates, 'prev');
                build_pagination_link($php_page, $updates, $page - 1);
            endif;

            $updates['page'] = $page;
            build_pagination_link($php_page, $updates, $page);


            if ($page < ceil($total_records / $rows_per_page)):
                $updates['page'] = $page + 1;
                build_pagination_link($php_page, $updates, $page + 1);
                build_pagination_link($php_page, $updates, 'next');
            endif;

            $updates['page'] = ceil($total_records / $rows_per_page);
            build_pagination_link($php_page, $updates, 'last');
            ?>
        </ul>

        <?php
    }
}

function build_pagination_link($php_page, $updates, $text)
{
    $page_link = update_parameters($updates);
    $link = "<li class=\"page-item\"><a class=\"pagination_link\" href=\"$php_page?$page_link\">$text</a></li>";
    echo $link;
}

function process_order_by($items, $default_order_by)
{
    $order_by = $default_order_by;
    if (isset($_GET['order_by'])) {
        if (str_starts_with($_GET['order_by'], "years:")) {
            usort($items, 'sortByYearColumn');
            return $items;
        } else if (str_starts_with($_GET['order_by'], "months:")) {
            usort($items, 'sortByMonthColumn');
            return $items;
        } else if (!empty(array_column($items, $_GET['order_by']))) {
            $order_by = $_GET['order_by'];
        }
    }
    $orderables = array_column($items, $order_by);
    $sort_order = $_GET['order'] == 'desc' ? SORT_DESC : SORT_ASC;
    array_multisort($orderables, $sort_order, SORT_NATURAL,
        $items, $sort_order, SORT_NATURAL);
    return $items;
}

function sortByYearColumn($item1, $item2)
{
    $year = substr($_GET['order_by'], 6);
    $count1 = $item1['years'][$year]['count'];
    $count2 = $item2['years'][$year]['count'];
    if ($count1 == $count2) {
        return 0;
    }
    $comparison = ($count1 < $count2) ? -1 : 1;
    return ($_GET['order'] == 'desc') ? $comparison : 0 - $comparison;
}

function sortByMonthColumn($item1, $item2)
{
    $month = substr($_GET['order_by'], 7);
    $count1 = $item1['months'][$month];
    $count2 = $item2['months'][$month];
    if ($count1 == $count2) {
        return 0;
    }
    $comparison = ($count1 < $count2) ? -1 : 1;
    return ($_GET['order'] == 'desc') ? $comparison : 0 - $comparison;
}

function build_sorter_link($php_page, $column, $column_name)
{
    $sort_arrow = isset($_GET['order_by']) && ($_GET['order_by'] == $column)
    && ($_GET['order'] == 'desc') ? "▴" : "▾";

    $params = array(
        'perspective' => $_SESSION['perspective'],
        'order_by' => $column,
        'order' => (($_GET['order'] == 'desc') ? 'asc' : 'desc')
    );

    echo '<a class="col_sorter" 
    href="' . $php_page . update_parameters($params) . '">'
        . $column_name . " " . $sort_arrow . '</a>';
}

function adjust_period_start_month($items)
{
    $adjusted_items = array();
    if (sizeof($items) > 0) {
        $start_period_month = isset($_SESSION['period_start_month']) ? $_SESSION['period_start_month'] : 1;
        $adjustment = array_search($start_period_month, array_keys($items[0]['months']));
        $shortMonthNames = array();
        for ($i = 0; $i < 12; $i++) {
            $lookup = $i + $adjustment;
            if ($lookup > 12) {
                $lookup = $lookup - 12;
            }
            $shortMonthNames[] = date('M', mktime(0, 0, 0, $lookup + 1, 10));
        }
        foreach ($items as $item) {
            $adjusted_item = array();
            $adjusted_item['id'] = $item['id'];
            $adjusted_item['name'] = $item['name'];
            for ($i = 0; $i < 12; $i++) {
                $adjusted_months[$shortMonthNames[$i]] = $item['months'][$shortMonthNames[$i]];
            }
            $adjusted_item['months'] = $adjusted_months;
            $adjusted_items[] = $adjusted_item;
        }
    }
    return $adjusted_items;
}

function getShortMonthNames()
{
    $shortMonthNames = array();
    for ($i = 1; $i <= 12; $i++) {
        $shortMonthNames[] = date('M', mktime(0, 0, 0, $i, 10));
    }
    return $shortMonthNames;
}

function getRowsPerPage(){
    $rows_per_page_index = isset($_SESSION['rows_per_page']) ? $_SESSION['rows_per_page'] : 1;
    $row_counts = array(16, 25, 50, 100, 200);
    return $row_counts[$rows_per_page_index - 1];
}

function paginate_items($items)
{
    $rows_per_page = getRowsPerPage();
    global $total_records;
    global $page;

    $total_records = count($items);
    if (isset($_GET['page'])) {
        $get_page = $_GET['page'];
        $page = (is_numeric($get_page) && $get_page > 0 && $get_page <= ($total_records / $rows_per_page) + 1) ? $get_page : 1;
    }

    $calc_page = ($page - 1) * $rows_per_page;
    return array_slice($items, $calc_page, $rows_per_page);
}

function getSpInclusions()
{
    global $mysqli;
    $query = "SELECT * FROM sp_inclusions";
    $stmt = $mysqli->prepare($query);
    $stmt->execute(array());
    $result = $stmt->get_result();
    $stmt->close();
    $sp_inclusions = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $sp_inclusions[] = $row['MushroomID'];
    }
    return $sp_inclusions;
}

function collate_years($items)
{
    $time_data_period = isset($_SESSION["time_data_period_years"]) ?
        $_SESSION["time_data_period_years"] : 1;

    $collated_items = array();
    foreach ($items as $item) {

        $years = array_keys($item['years']);
        $final_year = $years[count($years) - 1];

        $collated_item_data = array();
        $collated_item_data['id'] = $item['id'];
        $collated_item_data['name'] = $item['name'];
        $collated_item_data['years'] = array();

        $counter = 1;
        foreach ($years as $year) {
            if ($counter == 1) {
                $first_period_year = $year;
                $period_total = 0;
            }

            $counter++;
            $period_total += $item['years'][$year]['count'];

            if (($counter == $time_data_period + 1) || ($year == $final_year)) {
                $period = $time_data_period > 1 ? $first_period_year . "-" . $year : $first_period_year;
                $collated_item_data['years'][$period]['count'] = $period_total;
                $counter = 1;
            }
        }
        $collated_items[] = $collated_item_data;
    }
    return $collated_items;
}

function collate_years2($items)
{
    $time_data_period = isset($_SESSION["time_data_period_years"]) ?
        $_SESSION["time_data_period_years"] : 1;

    $collated_items = array();
    foreach ($items as $item) {
        $years = array_keys($item['years']);
        $final_year = $years[count($years) - 1];

        $collated_item_data = array();
        $collated_item_data['id'] = $item['id'];
        $collated_item_data['name'] = $item['name'];
        $collated_item_data['years'] = array();

        $counter = 1;
        foreach ($years as $year) {
            if ($counter == 1) {
                $first_period_year = $year;
                $period_total = 0;
            }

            $counter++;
            $period_total += $item['years'][$year];

            if (($counter == $time_data_period + 1) || ($year == $final_year)) {
                $period = $time_data_period > 1 ? $first_period_year . "-" . $year : $first_period_year;
                $collated_item_data['years'][$period]['count'] = $period_total;
                $counter = 1;
            }
        }
        $collated_items[] = $collated_item_data;
    }
    return $collated_items;
}

function collate_months($items)
{
    $collated_items = array();

    if (sizeof($items) > 0) {
        $months_in_period = isset($_SESSION["time_data_period_months"]) ?
            $_SESSION["time_data_period_months"] : 1;
        $month_names = array_keys($items[0]['months']);
        $final_month_name = $month_names[count($month_names) - 1];

        foreach ($items as $item) {
            $collated_item_data = array();
            $collated_item_data['id'] = $item['id'];
            $collated_item_data['name'] = $item['name'];
            $collated_item_data['months'] = array();
            $counter = 1;
            foreach ($month_names as $month_name) {
                if ($counter == 1) {
                    $first_month_in_period = $month_name;
                    $period_total = 0;
                }
                $counter++;
                $period_total += $item['months'][$month_name];
                if (($counter == $months_in_period + 1) || ($month_name == $final_month_name)) {

                    $column_name = $months_in_period == 1 ?
                        $month_name : $first_month_in_period . "-" . $month_name;

                    $collated_item_data['months'][$column_name] = $period_total;
                    $counter = 1;
                }
            }
            $collated_items[] = $collated_item_data;
        }
    }
    return $collated_items;
}

function getDivisor()
{
    $from_year = (isset($_SESSION["from_year"])) ? intval($_SESSION["from_year"]) : 2009;
    $to_year = (isset($_SESSION["to_year"])) ? intval($_SESSION["to_year"]) : intval(date("Y"));
    return $to_year - $from_year + 1;
}

function applyAverages($items)
{
    if (isset($_SESSION["seasonal_data_type"]) && $_SESSION["seasonal_data_type"] == "averages") {

        $start_year = isset($_SESSION["from_year"]) ? intval($_SESSION["from_year"]) : 2009;
        $end_year = isset($_SESSION["to_year"]) ? intval($_SESSION["to_year"]) : date("Y");
        $total_years = $end_year - $start_year;
        $periods_key = 'months';
        $items_with_average = array();

        foreach ($items as $item) {
            $item_data = array();
            $item_data['id'] = $item['id'];
            $item_data['name'] = $item['name'];
            $item_data[$periods_key] = array();

            $count = 0;
            foreach (array_keys($item[$periods_key]) as $period) {

                if (!is_null($item[$periods_key][$period])) {
                    $avg = number_format($item[$periods_key][$period] / $total_years, 1);
                }

                $item_data[$periods_key][$period] = $avg;
                $count += $item[$periods_key][$period];
            }
            $item_data['obs_count'] = $count;
            $item_data['obs_avg'] = $count / 12;

            if ($count > 0) {
                $items_with_average[] = $item_data;
            }
        }
        $items = $items_with_average;

    }
    return $items;
}

function add_months_summary($items)
{
    $items_with_average = array();

    foreach ($items as $item) {
        $item_data = array();
        $item_data['id'] = $item['id'];
        $item_data['name'] = $item['name'];
        $item_data['months'] = array();

        $count = 0;
        foreach (array_keys($item['months']) as $period) {
            $item_data['months'][$period] = $item['months'][$period];
            $count += $item['months'][$period];
        }
        $item_data['obs_count'] = $count;
        $item_data['obs_avg'] = $count / 12;

        if ($count > 0) {
            $items_with_average[] = $item_data;
        }
    }

    return $items_with_average;
}

function add_years_summary($items, $divisor)
{
    $items_with_average = array();

    foreach ($items as $item) {
        $item_data = array();
        $item_data['id'] = $item['id'];
        $item_data['name'] = $item['name'];
        $item_data['years'] = array();

        $count = 0;
        foreach (array_keys($item['years']) as $year) {
            $item_data['years'][$year] = $item['years'][$year];
            $count += $item['years'][$year]['count'];
        }
        $item_data['obs_count'] = $count;
        $item_data['obs_avg'] = $count / $divisor;

        if ($count > 0) {
            $items_with_average[] = $item_data;
        }
    }
    return $items_with_average;
}

function getAllObservations()
{
    global $mysqli;
    $query = "SELECT o.ObservationID, o.MushroomID, o.WalkId, o.ParkID, w.walkDate, p.ParkName, m.Genus, m.Species,
        b.BroadGroupID, b.BroadGroupName
            FROM observations AS o 
            INNER JOIN walks AS w ON o.WalkId = w.WalkID 
            INNER JOIN mushroom AS m ON o.MushroomID = m.MushroomID 
            INNER JOIN parks AS p ON o.ParkID = p.parkID
            INNER JOIN broadgroups AS b ON m.BroadGroupID = b.BroadGroupID
            ORDER BY o.ObservationID";

    $stmt = $mysqli->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $observations = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $row['BINOMIAL'] = $row['Genus'] . " " . $row['Species'];
        $row['MONTH'] = date("n", strtotime($row['walkDate']));
        $row['YEAR'] = date("Y", strtotime($row['walkDate']));
        $observations[] = $row;
    }
    return $observations;
}

function getAllParks()
{
    global $mysqli;
    $query = "SELECT p.parkID, p.ParkName, w.WalkID, w.walkDate,
        COUNT(DISTINCT w.WalkID) AS WalkCount,
        COUNT(DISTINCT o.ObservationID) AS ObsCount,
        (COUNT(DISTINCT o.ObservationID) / COUNT(DISTINCT w.WalkID)) AS ObsAvg,
        COUNT(DISTINCT m.MushroomID) AS SpeciesCount,
        (COUNT(DISTINCT m.MushroomID) / COUNT(DISTINCT w.WalkID)) AS SpecAvg
        FROM walks AS w
        INNER JOIN parks AS p ON w.parkID = p.parkID
        INNER JOIN observations AS o ON w.ParkID = o.parkID
        INNER JOIN mushroom AS m ON o.MushroomID = m.MushroomID
        GROUP BY p.parkID";
    $stmt = $mysqli->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $results = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
    return $results;
}

function getAllMushrooms()
{
    global $mysqli;

    $query = "SELECT m.MushroomID, m.Genus, m.Species, b.BroadGroupID, b.BroadGroupName,
        COUNT(DISTINCT o.ObservationID) AS count
        FROM mushroom AS m
		LEFT JOIN broadgroups AS b ON b.BroadGroupID = m.BroadGroupID
        LEFT JOIN observations AS o ON o.MushroomID = m.MushroomID
        GROUP BY m.MushroomID
		ORDER BY m.Genus, m.Species ASC";

    $stmt = $mysqli->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    $mushrooms = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $row['BINOMIAL'] = $row['Genus'] . " " . $row['Species'];
        $mushrooms[] = $row;
    }
    return $mushrooms;
}

function getAllParkSpecies()
{
    if (!isset($_SESSION["park_species"])) {
        if (!isset($_SESSION["observations"])) {
            $_SESSION["observations"] = getAllObservations();
        }
        $observations = $_SESSION["observations"];
        $parks_species = array();
        foreach ($observations as $observation) {
            $park_id = $observation["ParkID"];
            if (in_array($park_id, $parks_species)) {
                $parks_species[$park_id] = array();
            }
            $parks_species[$park_id][] = $observation['MushroomID'];
        }
        $_SESSION["park_species"] = $parks_species;
    }
    return $_SESSION["park_species"];
}