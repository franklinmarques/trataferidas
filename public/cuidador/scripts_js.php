<script src="<?= BASE_URL ?>js/jquery-3.4.1.min.js"></script>
<script src="<?= BASE_URL ?>js/jquery-ui.js"></script>
<script src="<?= BASE_URL ?>js/popper.min.js"></script>
<script src="<?= BASE_URL ?>js/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>js/chosen.jquery.js"></script>
<script src="<?= BASE_URL ?>js/datatables.min.js"></script>
<script src="<?= BASE_URL ?>js/owl.carousel.min.js"></script>
<script src="<?= BASE_URL ?>js/inputmask.js"></script>
<script src="<?= BASE_URL ?>js/tagsinput.js"></script>
<script src="<?= BASE_URL ?>js/flatpickr.js"></script>
<script src="<?= BASE_URL ?>js/flatpickr_l10n_pt.js"></script>
<script src="<?= BASE_URL ?>js/summernote.js"></script>


<script>

    $(function () {
        $('[data-bs-toggle="tooltip"]').tooltip({
            template: '<div class="tooltip" role="tooltip"><div class="arrow"></div><div class="tooltip-inner bg-primary"></div></div>'
        });
    });

    $('.rg').inputmask({mask: '999999999', greedy: false});
    $('.cnpj').inputmask({mask: '99.999.999/9999-99', greedy: false});
    $('.zip_code').inputmask({mask: '99999999', clearIncomplete: false});
    $('.phone').inputmask({mask: '99999999999', greedy: false, clearIncomplete: false});

    $('.tagsinput').tagsinput({
        trimValue: true
    });


    $.ajaxSetup({
        type: 'POST',
        dataType: 'json',
        error: function (jqXHR, textStatus, errorThrown) {
            if (navigator.onLine) {
                if (jqXHR.status === 401) {
                    $('#session_timeout').modal('show');
                } else if (jqXHR.status !== 0) {
                    console.log(textStatus + ' ' + jqXHR.status + ': ' + errorThrown);
                    alert(textStatus + ' ' + jqXHR.status + ': ' + errorThrown);
                }
            } else {
                if (jqXHR.status === 0) {
                    alert(textStatus + ' ' + jqXHR.status + ': ' + 'Disconnected');
                }
            }
        }
    });

    $.extend(true, $.fn.dataTable.defaults, {
        language: {
            url: '<?= BASE_URL . 'js/datatables/lang_pt-br.json' ?>'
        }
    });

    $(document).on('shown.bs.tab', () => {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });

    window.clearErrors = (form) => {
        $(form).find('input, select, textarea').removeClass('is-invalid');
        $(form).find('div.invalid-feedback').hide().html('');
    };

    function fillForm(form, json) {
        $.each(json, (key, value) => {
            const input = $(form).find('[name="' + key + '"]');
            if (input.length === 0) {
                return;
            }
            if (input.is(':radio')) {
                $(form).find('[name="' + key + '"][value="' + value + '"]').prop('checked', true);
            } else if (input.is(':checkbox')) {
                if (typeof value === 'boolean') {
                    value = value ? 1 : 0;
                } else if (value === null) {
                    value = 0;
                }
                input.prop('checked', input.val() === value.toString());
            } else {
                input.val(value === null ? '' : value.toString());
            }
        });
    }

</script>