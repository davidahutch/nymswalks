
// DOCUMENT READY *****************************************************************************************************
document.addEventListener("DOMContentLoaded", function(){

    let $view_table = $('#view_table');
    let $view_perspective = $('#view_perspective');
    let $to_year = $('#to_year');
    let $all_parks = $('#all_parks');
    let $nyc_parks= $('#nyc_parks');
    let $non_nyc_parks = $('#non_nyc_parks');

    $view_table.on('change', function () {
        const table = $(this).val().split(": ")[0];
        const multi_perpectives = ["broadgroup", "broadgroups", "mushrooms", "park", "parks"];
        $view_perspective.empty();
        $view_perspective.append($('<option>', {
            value: 'overview',
            text: 'overview'
        }));
        if (multi_perpectives.includes(table)) {
            $view_perspective.append($('<option>', {
                value: 'tseriesdata',
                text: 'time series observations'
            }));
            $view_perspective.append($('<option>', {
                value: 'seasonaldata',
                text: 'seasonal observations'
            }));
            let current_perspective = $('#current_perspective').val();
            if(current_perspective === 'none'){
                current_perspective = "overview";
            }
            $view_perspective.val(current_perspective);
        }
    });

    // update active state of view selector when a new page is loaded
    if ($('#current_perspective').val() !== "none") {
        $('#update_view_button').addClass("nyms_btn_inactive");
    }

    // display loading message when pagination link clicked
    $(".pagination_link").on('click', function () {
        showLoadingMessage();
    });

    // display loading message when column sorter link clicked
    $(".col_sorter").on('click', function () {
        showLoadingMessage();
    });

    $('#from_year').on('change',(event) => {
        const earliest_to_year = Number(event.target.value);
        const current_year = new Date().getFullYear();
        const selected_to_year = $('#to_year :selected').val();
        $to_year.empty();
        for (let i = earliest_to_year; i <= current_year; i++) {
            $to_year.append($('<option>', {
                value: i,
                text: '\xa0' + i
            }));
        }
        const options = $('#to_year option');
        const values= $.map(options, e => $(e).val());
        const to_year_option_index = $.inArray(selected_to_year, values);
        if(to_year_option_index > -1){
            $to_year.val(selected_to_year);
        }
    });

    $all_parks.on('click', function () {
        const chked = !!(this.checked);
        let _thisRef = this;
        
        $('.nyc:checkbox').each(function () {
            _thisRef.checked = chked;
        });
        $('.non_nyc:checkbox').each(function () {
            _thisRef.checked = chked;
        });
        $('.nyc_rv:checkbox').each(function () {
            _thisRef.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        $('.non_nyc_rv:checkbox').each(function () {
            _thisRef.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        $nyc_parks.prop("checked", chked);
        $non_nyc_parks.prop("checked", chked);
    });

    $nyc_parks.on('click', function () {
        const chked = !!(this.checked);
        let _thisRef = this;
        $('.nyc:checkbox').each(function () {
            _thisRef.checked = chked;
        });
        $('.nyc_rv:checkbox').each(function () {
            _thisRef.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        if (chked) {
            if ($non_nyc_parks.prop("checked")) {
                $all_parks.prop("checked", true);
            }
        } else {
            $all_parks.prop("checked", false);
        }
    });

    $non_nyc_parks.on('click', function () {
        const chked = !!(this.checked);
        let _thisRef = this;
        $('.non_nyc:checkbox').each(function () {
            _thisRef.checked = chked;
        });
        $('.non_nyc_rv:checkbox').each(function () {
            _thisRef.checked = ($('#exclude_rv_parks').prop("checked")) ? false : chked;
        });
        if (chked) {
            if ($nyc_parks.prop("checked")) {
                $all_parks.prop("checked", true);
            }
        } else {
            $all_parks.prop("checked", false);
        }
    });

    $('#exclude_rv_parks').on('click', function () {
        const chked = !!(this.checked);
        let _thisRef = this;
        if (chked) {
            $('.non_nyc_rv:checkbox').each(function () {
                _thisRef.checked = false;
            });
            $('.nyc_rv:checkbox').each(function () {
                _thisRef.checked = false;
            });
        } else {
            if ($all_parks.prop("checked")) {
                $('.non_nyc_rv:checkbox').each(function () {
                    _thisRef.checked = true;
                });
                $('.nyc_rv:checkbox').each(function () {
                    _thisRef.checked = true;
                });
            } else {
                if ($nyc_parks.prop("checked")) {
                    $('.nyc_rv:checkbox').each(function () {
                        _thisRef.checked = true;
                    });
                }
                if ($non_nyc_parks.prop("checked")) {
                    $('.non_nyc_rv:checkbox').each(function () {
                        _thisRef.checked = true;
                    });
                }
            }
        }
    });

    $('#park_checkboxes input[type=checkbox]').on('click', function () {
        if (!(this.checked)) {
            if ($all_parks.prop("checked")) {
                ($all_parks.prop("checked", false))
            }
            if ($nyc_parks.prop("checked")) {
                ($nyc_parks.prop("checked", false))
            }
            if ($non_nyc_parks.prop("checked")) {
                ($non_nyc_parks.prop("checked", false))
            }
        }
    });

    $('#all_months').on('click', function () {
        const chked = !!(this.checked);
        let _thisRef = this;
        $('.month_chkbox').each(function () {
            _thisRef.checked = chked;
        });
    });

    $('#month_checkboxes input[type=checkbox]').on('click', function () {
        if (!(this.checked)) {
            ($('#all_months').prop("checked", false))
        } else {
            if ($('#month_checkboxes input[type="checkbox"]:checked').length === 12) {
                ($('#all_months').prop("checked", true))
            }
        }
    });

    $('#all_broadgroups').on('click', function () {
        const chked = !!(this.checked);
        let _thisRef = this;
        $('.broadgroup_chkbox').each(function () {
            _thisRef.checked = chked;
        });
    });

    $('#broadgroups_checkboxes input[type=checkbox]').on('click', function () {
        if (!(this.checked)) {
            ($('#all_broadgroups').prop("checked", false))
        } else {
            if ($('#broadgroups_checkboxes input[type="checkbox"]:checked').length === 12) {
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
    $view_table.val($('#current_table').val());
});

function showLoadingMessage() {
    document.getElementById('loading-overlay').style.display = 'block';
}

function update_view() {
    showLoadingMessage();
    const view_table = $('#view_table :selected').val();
    const view_perspective = $('#view_perspective :selected').val();
    window.location = "https://printspace.nyc/nymswalks/"
        + view_table + "/" + view_table
        + ".php?perspective=" + view_perspective
        + "&page=1";
}
