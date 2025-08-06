<?php
session_start();
?>
<!doctype html>
<html lang="en" style="height: 100%">
<?php
require_once 'process.php';
add_document_head("walk lists demo");
add_page_header("Walk Lists Demo");
addSideNav(array(), array());
add_overlays();
?>
<div class="nyms_table_content">
    <br>
    <h4><b>description:</b></h4>
    <p>
        This demo application provides read-only access to observation data recorded during NYMS walks from
        2009 to early 2025. It uses a database constructed from the lists in the "Resources/Walk Lists"
        section of the NYMS website. The database has records for individual observations and for collections
        of observations related to particular species, broad groups, walks and parks.
    </p>
    <br><br>
    <h4><b>navigating:</b></h4>
    <p>
        The <b>"table / perspective"</b> controls on the top of the left sidebar on each page can be used in
        combination to load specific sets of data. Each table can be viewed in an "overview"
        perspective and those for species, broad groups and parks can be also be viewed in "time series" and
        "seasonal" perspectives. The data sets are paginated and have embedded links at various points to navigate
        to more detailed views.
    </p>
    <br><br>
    <h4><b>filters and settings:</b></h4>
    <p>
        Filter and settings controls for data views are shown in the left sidebar. These can be used to refine
        data sets and to control how they're presented. Filters can be reset individually or altogether using the
        "clear filters" button. Data can be sorted by clicking the column headers on the various data set views.
    </p>
</div>
</body>
</html>
