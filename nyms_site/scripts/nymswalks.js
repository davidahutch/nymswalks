
// DOCUMENT READY *****************************************************************************************************
$(document).ready(function () {

    // update options in perspective selector and the active state of the "update view" button when new table selected
    $('#view_table').change(function () {
        var table = $(this).val().split(": ")[0];
        const multi_perpectives = ["broadgroup", "broadgroups", "mushrooms", "park", "parks"];
        $('#view_perspective').empty();
        $('#view_perspective').append($('<option>', {
            value: 'overview',
            text: 'overview'
        }));
        if (multi_perpectives.includes(table)) {
            $('#view_perspective').append($('<option>', {
                value: 'tseriesdata',
                text: 'time series observations'
            }));
            $('#view_perspective').append($('<option>', {
                value: 'seasonaldata',
                text: 'seasonal observations'
            }));
            var current_perspective = $('#current_perspective').val();
            if(current_perspective == 'none'){
                current_perspective = "overview";
            }
            $('#view_perspective').val(current_perspective);
        }
        updateViwButtonEnabled();
    });

    // update the active state of the "update view" button when new perspective selected
    $('#view_perspective').change(function () {
        updateViwButtonEnabled();
    });

    // update active state of view selector when a new page is loaded
    if ($('#current_perspective').val() != "none") {
        $('#update_view_button').addClass("nyms_btn_inactive");
    }



    // display loading message when pagination link clicked
    $(".pagination_link").click(function () {
        showLoadingMessage();
    });

    // display loading message when column sorter link clicked
    $(".col_sorter").click(function () {
        showLoadingMessage();
    });

    $('#from_year').on('change',(event) => {
        var earliest_to_year = Number(event.target.value);
        var current_year = new Date().getFullYear();
        var selected_to_year = $('#to_year :selected').val();
        $('#to_year').empty();
        for (let i = earliest_to_year; i <= current_year; i++) {
            $('#to_year').append($('<option>', {
                value: i,
                text: '\xa0' + i
            }));
        }
        var options = $('#to_year option');
        var values = $.map(options, e => $(e).val());
        var to_year_option_index = $.inArray(selected_to_year, values);
        if(to_year_option_index > -1){
            $('#to_year').val(selected_to_year);
        }
    });

    $('#all_parks').click(function (event) {
        var chked = (this.checked) ? true : false;
        $('.nyc:checkbox').each(function () {
            this.checked = chked;
        });
        $('.non_nyc:checkbox').each(function () {
            this.checked = chked;
        });
        $('.nyc_rv:checkbox').each(function () {
            this.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        $('.non_nyc_rv:checkbox').each(function () {
            this.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        $('#nyc_parks').prop("checked", chked);
        $('#non_nyc_parks').prop("checked", chked);
    });

    $('#nyc_parks').click(function (event) {
        var chked = (this.checked) ? true : false;
        $('.nyc:checkbox').each(function () {
            this.checked = chked;
        });
        $('.nyc_rv:checkbox').each(function () {
            this.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        if (chked) {
            if ($('#non_nyc_parks').prop("checked")) {
                $('#all_parks').prop("checked", true);
            }
        } else {
            $('#all_parks').prop("checked", false);
        }
    });

    $('#non_nyc_parks').click(function (event) {

        var chked = (this.checked) ? true : false;
        $('.non_nyc:checkbox').each(function () {
            this.checked = chked;
        });
        $('.non_nyc_rv:checkbox').each(function () {
            this.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        if (chked) {
            if ($('#nyc_parks').prop("checked")) {
                $('#all_parks').prop("checked", true);
            }
        } else {
            $('#all_parks').prop("checked", false);
        }
    });

    $('#exclude_rv_parks').click(function (event) {

        var chked = (this.checked) ? true : false;
        if (chked) {
            $('.non_nyc_rv:checkbox').each(function () {
                this.checked = false;
            });
            $('.nyc_rv:checkbox').each(function () {
                this.checked = false;
            });
        } else {
            if ($('#all_parks').prop("checked")) {
                $('.non_nyc_rv:checkbox').each(function () {
                    this.checked = true;
                });
                $('.nyc_rv:checkbox').each(function () {
                    this.checked = true;
                });
            } else {
                if ($('#nyc_parks').prop("checked")) {
                    $('.nyc_rv:checkbox').each(function () {
                        this.checked = true;
                    });
                }
                if ($('#non_nyc_parks').prop("checked")) {
                    $('.non_nyc_rv:checkbox').each(function () {
                        this.checked = true;
                    });
                }
            }
        }
    });

    $('#park_checkboxes input[type=checkbox]').click(function () {
        if (!(this.checked)) {
            if ($('#all_parks').prop("checked")) {
                ($('#all_parks').prop("checked", false))
            }
            if ($('#nyc_parks').prop("checked")) {
                ($('#nyc_parks').prop("checked", false))
            }
            if ($('#non_nyc_parks').prop("checked")) {
                ($('#non_nyc_parks').prop("checked", false))
            }
        }
    });

    $('#all_months').click(function (event) {
        var chked = (this.checked) ? true : false;
        $('.month_chkbox').each(function () {
            this.checked = chked;
        });
    });

    $('#month_checkboxes input[type=checkbox]').click(function () {
        if (!(this.checked)) {
            ($('#all_months').prop("checked", false))
        } else {
            if ($('#month_checkboxes input[type="checkbox"]:checked').length == 12) {
                ($('#all_months').prop("checked", true))
            }
        }
    });

    $('#all_broadgroups').click(function (event) {
        var chked = (this.checked) ? true : false;
        $('.broadgroup_chkbox').each(function () {
            this.checked = chked;
        });
    });

    $('#broadgroups_checkboxes input[type=checkbox]').click(function () {
        if (!(this.checked)) {
            ($('#all_broadgroups').prop("checked", false))
        } else {
            if ($('#broadgroups_checkboxes input[type="checkbox"]:checked').length == 12) {
                ($('#all_broadgroups').prop("checked", true))
            }
        }
    });

    // hilight text field when text filter activated
    $(".text_filter_details").on('toggle', () => {
        const input = document.getElementById("text_filter");
        input.focus();
        input.select();
    });

    // set the selected value for the currenttable
    $('#view_table').val($('#current_table').val());
});

function updateViwButtonEnabled(){
    // var activateViewButton = ($('#current_table').val() != $('#view_table').val())
    //     || ($('#current_perspective').val() != $('#view_perspective').val());
    // if (activateViewButton) {
    //     $('#update_view_button').removeClass("nyms_btn_inactive");
    // } else {
    //     $('#update_view_button').addClass("nyms_btn_inactive");
    // }
}

function showLoadingMessage() {
    document.getElementById('loading-overlay').style.display = 'block';
}

function update_view() {
    showLoadingMessage();
    var view_table = $('#view_table :selected').val();
    var view_perspective = $('#view_perspective :selected').val();
    var url = "https://printspace.nyc/nymswalks/"
        + view_table + "/" + view_table
        + ".php?perspective=" + view_perspective
        + "&page=1";

    window.location = url;
}


function run_update_view() {

    showLoadingMessage();

    // document.getElementById('loading-overlay').style.display = 'block';
    var view_table = $('#view_table :selected').val();
    var view_presentation = $('#view_presentation :selected').val();
    var id_param = $("#id_param").val();

    var url = "../"
        + view_table + "/" + view_table
        + ".php?perspective=" + view_presentation
        + id_param
        + "&page=1";

    window.location = url;
}