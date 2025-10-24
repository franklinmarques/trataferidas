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

    $('.date').inputmask({mask: '99/99/9999', greedy: false});
    $('.rg').inputmask({mask: '999999999', greedy: false});
    $('.cnpj').inputmask({mask: '99.999.999/9999-99', greedy: false});
    $('.zip_code').inputmask({mask: '99999999', clearIncomplete: false});
    $('.phone').inputmask({mask: '99999999999', greedy: false, clearIncomplete: false});

    $('.tagsinput').tagsinput({
        trimValue: true
    });

    $(".flatpickr.date").flatpickr({
        altFormat: 'd/m/Y',
        dateFormat: 'd/m/Y',
        // dateFormat: 'Y-m-d',
        altInput: true,
        static: true,
        // defaultDate: 'today'
    });

    $(".flatpickr.short_time").flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
        // defaultDate: 'today'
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
            if (input.is(':file')) {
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


    // const recognition = createRecognition();
    let listening = false;

    function toggleSpeech(elem, target) {
        const recognition = createRecognition(elem, document.getElementById(target));
        if (!recognition) return;
        listening ? recognition.stop() : recognition.start();
    }


    function createRecognition(elem, target) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = SpeechRecognition !== undefined ? new SpeechRecognition() : null;
        if (!recognition) {
            alert('Speech Recognition not found!');
            return null;
        }
        recognition.lang = 'pt-BR';
        recognition.continuous = true;
        recognition.onstart = () => {
            listening = true;
            console.log('Speech Recognition started');
            elem.innerHTML = '<i class="fa fa-microphone-slash"></i></span>';
        };
        recognition.onend = () => {
            listening = false;
            console.log('Speech Recognition finished');
            elem.innerHTML = '<i class="fa fa-microphone"></i></span>';
        };
        recognition.onerror = e => {
            recognition.abort();
            listening = false;
            console.log('Speech Recognition error', e);
        };
        recognition.onresult = e => {
            let text = e.results.length > 1 ? [] : [target.value];
            for (const value of Object.values(e.results)) {
                const word = value[0].transcript + '.';
                text.push(word.charAt(0).toUpperCase() + word.slice(1));
            }
            target.value = text.join(' ');
            console.log('Speech Recognition set results', e);
        };
        return recognition;
    }

</script>