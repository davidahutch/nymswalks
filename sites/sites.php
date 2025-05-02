<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>sites</title>
</head>

<script>
    var add_area = function (selected_area) {
        selectElement =
            document.querySelector('#area_select');
        output = selectElement.value;
        $.post("process_sites.php",
            {selected_area: output},
            function (data, status) {
                $("#areas").empty().append(data);
            }
        )
    };
</script>

<body>

<?php
require_once '../process.php';
require_once 'process_sites.php';

$result = load_filtered_rows();

/** NOTIFICATION AREA *************************************************************************************************/
if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type'] ?>">
        <?php
        echo $_SESSION['message'];
        unset($_SESSION['message']);
        ?>
    </div>
<?php endif;
?>
<nav class="navbar navbar-inverse">
    <div class="container-fluid">
        <div class="navbar-header">
            <p class="navbar-brand">NYMS Recorded Walk Data - Sites</p>
        </div>
    </div>
</nav>

<!-- SIDE NAV *********************************************************************************************************/-->
<div class="col-sm-3">
    <br>
    <div class="row p-20">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="col-sm-16">filter by area:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_areas">all areas</label>
                    <input class="col-sm-3" type="radio" name="area_filter" id="all_areas" value="all_areas"
                        <?php echo(get_checked_value('area_filter', 'all_areas', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_areas">selected areas</label>
                    <input class="col-sm-3" type="radio" name="area_filter" id="selected_areas" value="selected_areas"
                        <?php echo(get_checked_value('area_filter', 'selected_areas', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- areas selection form -->
        <?php if (isset($_SESSION['area_filter']) && $_SESSION['area_filter'] == 'selected_areas') { ?>
            <form action="process_sites.php" method="post">
                <div class="form-group">
                    <div class="row h-25">
                        <label for="area_select" class="col-sm-3 text-right">add:</label>
                        <select name="area_select" id="area_select" style="width: 150px; height: 24px; padding: 0px;"
                                class="col-sm-7 form-control" onchange="add_area()">
                            <option value=""> -- select an area --</option>
                            <?php
                            foreach (getAreasList() as $area):
                                echo '<option value="' . $area['ID'] . '">' . $area['NAME'] . '</option>';
                            endforeach;
                            ?>
                        </select>
                    </div>
                </div>
                <!-- selected areas -->
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <div id="areas" class="col-sm-9">
                            <?php if (isset($_SESSION['selected_areas'])) {
                                echo preg_replace("/\s*,/", ",", getAreasListString());
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <button type="submit" class="col-sm-3 btn btn-light" name="save_areas">apply</button>
                    </div>
                </div>
            </form>
        <?php } ?>
    </div>
    <br><br>
    <div class="row p-20">
        <div class="col-sm-2">
            <a href="../index.php">home</a>
        </div>
    </div>
</div>

<!-- TABLE *************************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h3"><?php get_table_description("sites", strlen(getAreasListString()) > 0) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="sites.php?<?php echo(update_parameters(array('order_by' => 'name', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Name</a>
                </th>
                <th>
                    <a href="sites.php?<?php echo(update_parameters(array('order_by' => 'area_id', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Area
                </th>
            </tr>
            </thead>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <!-- add data fields -->
                    <td><a href="site.php?site_id=<?php echo $row['ID']; ?>"><?php echo $row['NAME']; ?></a></td>
                    <td><?php echo getAreaName($row['AREA_ID']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <!-- pagination -->
        <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
            <ul class="pagination">
                <!-- link for first page -->
                <li class="page-item"><a href="sites.php?page=1">first</a></li>
                <!-- links for "previous" and the previous page if not on page 1 -->
                <?php if ($page > 1): ?>
                    <li class="page-item"><a href="sites.php?page=<?php echo $page - 1 ?>">&laquo;</a></li>
                    <li class="page-item"><a class="page-link" href="sites.php?page=<?php echo $page - 1 ?>">
                            <?php echo $page - 1 ?></a></li>
                <?php endif; ?>
                <!-- active page link with hilight -->
                <li class="page-item active"><a class="page-link" href="sites.php?page=<?php echo $page ?>">
                        <?php echo $page ?></a></li>
                <!-- link for "next" and the next page if not on last page -->
                <?php if ($page < ceil($total_pages / $num_results_on_page)): ?>
                    <li class="page-item"><a class="page-link" href="sites.php?page=<?php echo $page + 1 ?>">
                            <?php echo $page + 1 ?></a></li>
                    <li class="next"><a href="sites.php?page=<?php echo $page + 1 ?>">
                            &raquo;</a></li>
                <?php endif; ?>
                <!-- link for last page -->
                <li class="page-item"><a class="page-link"
                                         href="sites.php?page=<?php echo ceil($total_pages / $num_results_on_page) ?>">
                        last</a></li>
            </ul>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
