</div>

</div>

<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/datatables.min.js"></script>
<script src="js/select2.full.min.js"></script>
<script src="js/jquery.inputmask.js"></script>
<script src="js/jquery.inputmask.date.extensions.js"></script>
<script src="js/jquery.inputmask.extensions.js"></script>
<script src="js/moment.min.js"></script>
<script src="js/bootstrap-datepicker.js"></script>
<script src="js/icheck.min.js"></script>
<script src="js/fastclick.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/jquery.slimscroll.min.js"></script>
<script src="js/jquery.fancybox.pack.js"></script>
<script src="js/jquery.maskMoney.min.js"></script>
<script src="js/app.min.js"></script>
<script src="js/jscolor.js"></script>
<script src="js/on-off-switch.js"></script>
<script src="js/on-off-switch-onload.js"></script>
<script src="js/clipboard.min.js"></script>
<script src="js/summernote.js"></script>
<script src="js/demo.js"></script>
<script src="js/tagsinput.js"></script>


<script>

    $(function () {

        $(document).ready(function () {
            $('#editor1').summernote({
                height: 300
            });
            $('#editor2').summernote({
                height: 300
            });
            $('#editor3').summernote({
                height: 300
            });
            $('#editor4').summernote({
                height: 300
            });
            $('#editor5').summernote({
                height: 300
            });
            $('#editor_short').summernote({
                height: 100
            });
        });

        $('.cpf').inputmask({mask: '999.999.999-99', greedy: false});
        $('.rg').inputmask({mask: '99.999.999-9', greedy: false});
        $('.cnpj').inputmask({mask: '99.999.999/9999-99', greedy: false});
        $('.zip_code').inputmask({mask: '99999-999', clearIncomplete: false});
        $('.number').inputmask({
            mask: '99999999999',
            placeholder: '',
            clearIncomplete: false
        });
        $('.money').maskMoney({
            decimal: ',',
            thousands: '.'
        });
        $('.date').inputmask('dd/mm/yyyy', {placeholder: 'dd-mm-yyyy'});

        //Initialize Select2 Elements
        $('.select2').select2();

        //Datemask dd/mm/yyyy
        $('#datemask').inputmask('dd-mm-yyyy', {placeholder: 'dd-mm-yyyy'});
        //Datemask2 mm/dd/yyyy
        $('#datemask2').inputmask('mm-dd-yyyy', {placeholder: 'mm-dd-yyyy'});
        //Money Euro
        $('[data-mask]').inputmask();

        //Date picker
        $('#datepicker').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayBtn: 'linked'
        });

        $('#datepicker1').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayBtn: 'linked'
        });

        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
            checkboxClass: 'icheckbox_minimal-blue',
            radioClass: 'iradio_minimal-blue'
        });
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
            checkboxClass: 'icheckbox_minimal-red',
            radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });

        $.extend(true, $.fn.dataTable.defaults, {
            'language': {
                'url': '<?= ADMIN_URL . 'js/datatables_lang_pt-br.json' ?>'
            }
        });

        $("#example1").DataTable();
        $('#example2').DataTable({
            paging: true,
            lengthChange: false,
            searching: false,
            ordering: true,
            info: true,
            autoWidth: false
        });
        $("#example3").DataTable({
            order: [[1, 'desc'], [2, 'desc']]
        });

        $('#confirm-delete').on('show.bs.modal', function (e) {
            $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
        });

        $('#confirm-approve').on('show.bs.modal', function (e) {
            $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
        });

    });


    function confirmDelete() {
        return confirm("Are you sure want to delete this data?");
    }

    function confirmActive() {
        return confirm("Are you sure want to Active?");
    }

    function confirmInactive() {
        return confirm("Are you sure want to Inactive?");
    }

</script>

<script type="text/javascript">
    function showDiv(elem) {
        if (elem.value === 0) {
            document.getElementById('photo_div').style.display = "none";
            document.getElementById('icon_div').style.display = "none";
        }
        if (elem.value === 1) {
            document.getElementById('photo_div').style.display = "block";
            document.getElementById('photo_div_existing').style.display = "block";
            document.getElementById('icon_div').style.display = "none";
        }
        if (elem.value === 2) {
            document.getElementById('photo_div').style.display = "none";
            document.getElementById('photo_div_existing').style.display = "none";
            document.getElementById('icon_div').style.display = "block";
        }
    }

    function showContentInputArea(elem) {
        if (elem.value === 'Full Width Page Layout') {
            document.getElementById('showPageContent').style.display = "block";
        } else {
            document.getElementById('showPageContent').style.display = "none";
        }
    }
</script>

<script type="text/javascript">

    $(document).ready(function () {

        $('#btnAddFaq').click(function () {

            let trNew1 = '';

            const fqTitle = '<input autocomplete="off" type="text" class="form-control" name="fq_title[]" style="width: 100%">';

            const fqContent = '<textarea class="form-control" cols="30" rows="10" name="fq_content[]" style="width: 100%; height: 50px;"></textarea>';

            const fqDelete = '<a href="javascript:void()" class="Delete1 btn btn-danger btn-xs">X</a>';

            trNew1 = trNew1 + '<tr> ';

            trNew1 += '<td>' + fqTitle + '</td>';
            trNew1 += '<td>' + fqContent + '</td>';
            trNew1 += '<td>' + fqDelete + '</td>';

            trNew1 = trNew1 + ' </tr>';

            $('#fqSection tbody').append(trNew1);

        });

        $('#fqSection').delegate('a.Delete1', 'click', function () {
            $(this).parent().parent().fadeOut('slow').remove();
            return false;
        });

    });


    $(document).ready(function () {

        $('#btnAddOpenningHour').click(function () {

            let trNew1 = '';

            const fqTitle = '<input autocomplete="off" type="text" class="form-control" name="oh_day[]" style="width: 100%">';

            const fqContent = '<input autocomplete="off" type="text" class="form-control" name="oh_time[]" style="width: 100%">';

            const fqDelete = '<a href="javascript:void()" class="Delete1 btn btn-danger btn-xs">X</a>';

            trNew1 = trNew1 + '<tr> ';

            trNew1 += '<td>' + fqTitle + '</td>';
            trNew1 += '<td>' + fqContent + '</td>';
            trNew1 += '<td>' + fqDelete + '</td>';

            trNew1 = trNew1 + ' </tr>';

            $('#ohSection tbody').append(trNew1);

        });

        $('#ohSection').delegate('a.Delete1', 'click', function () {
            $(this).parent().parent().fadeOut('slow').remove();
            return false;
        });

    });


    const items = {};
    for (let i = 1; i <= 24; i++) {
        items[i] = document.getElementById('tabField' + i);
    }

    if (items[1] !== null) {
        items[1].style.display = 'block';
    }
    if (items[2] !== null) {
        items[2].style.display = 'block';
    }
    if (items[3] !== null) {
        items[3].style.display = 'block';
    }
    if (items[4] !== null) {
        items[4].style.display = 'none';
    }

    if (items[5] !== null) {
        items[5].style.display = 'block';
    }
    if (items[6] !== null) {
        items[6].style.display = 'block';
    }
    if (items[7] !== null) {
        items[7].style.display = 'block';
    }
    if (items[8] !== null) {
        items[8].style.display = 'none';
    }

    if (items[9] !== null) {
        items[9].style.display = 'block';
    }
    if (items[10] !== null) {
        items[10].style.display = 'block';
    }
    if (items[11] !== null) {
        items[11].style.display = 'block';
    }
    if (items[12] !== null) {
        items[12].style.display = 'none';
    }

    if (items[13] !== null) {
        items[13].style.display = 'block';
    }
    if (items[14] !== null) {
        items[14].style.display = 'block';
    }
    if (items[15] !== null) {
        items[15].style.display = 'block';
    }
    if (items[16] !== null) {
        items[16].style.display = 'none';
    }

    if (items[17] !== null) {
        items[17].style.display = 'block';
    }
    if (items[18] !== null) {
        items[18].style.display = 'block';
    }
    if (items[19] !== null) {
        items[19].style.display = 'block';
    }
    if (items[20] !== null) {
        items[20].style.display = 'none';
    }

    if (items[21] !== null) {
        items[21].style.display = 'block';
    }
    if (items[22] !== null) {
        items[22].style.display = 'block';
    }
    if (items[23] !== null) {
        items[23].style.display = 'block';
    }
    if (items[24] !== null) {
        items[24].style.display = 'none';
    }

    function funcTab1(elem) {
        const txt = elem.value;
        if (txt === 'Image Advertisement') {
            items[1].style.display = 'block';
            items[2].style.display = 'block';
            items[3].style.display = 'block';
            items[4].style.display = 'none';
        }
        if (txt === 'Adsense Code') {
            items[1].style.display = 'none';
            items[2].style.display = 'none';
            items[3].style.display = 'none';
            items[4].style.display = 'block';
        }
    }

    function funcTab2(elem) {
        const txt = elem.value;
        if (txt === 'Image Advertisement') {
            items[5].style.display = 'block';
            items[6].style.display = 'block';
            items[7].style.display = 'block';
            items[8].style.display = 'none';
        }
        if (txt === 'Adsense Code') {
            items[5].style.display = 'none';
            items[6].style.display = 'none';
            items[7].style.display = 'none';
            items[8].style.display = 'block';
        }
    }

    function funcTab3(elem) {
        const txt = elem.value;
        if (txt === 'Image Advertisement') {
            items[9].style.display = 'block';
            items[10].style.display = 'block';
            items[11].style.display = 'block';
            items[12].style.display = 'none';
        }
        if (txt === 'Adsense Code') {
            items[9].style.display = 'none';
            items[10].style.display = 'none';
            items[11].style.display = 'none';
            items[12].style.display = 'block';
        }
    }

    function funcTab4(elem) {
        const txt = elem.value;
        if (txt === 'Image Advertisement') {
            items[13].style.display = 'block';
            items[14].style.display = 'block';
            items[15].style.display = 'block';
            items[16].style.display = 'none';
        }
        if (txt === 'Adsense Code') {
            items[13].style.display = 'none';
            items[14].style.display = 'none';
            items[15].style.display = 'none';
            items[16].style.display = 'block';
        }
    }

    function funcTab5(elem) {
        const txt = elem.value;
        if (txt === 'Image Advertisement') {
            items[17].style.display = 'block';
            items[18].style.display = 'block';
            items[19].style.display = 'block';
            items[20].style.display = 'none';
        }
        if (txt === 'Adsense Code') {
            items[17].style.display = 'none';
            items[18].style.display = 'none';
            items[19].style.display = 'none';
            items[20].style.display = 'block';
        }
    }

    function funcTab6(elem) {
        const txt = elem.value;
        if (txt === 'Image Advertisement') {
            items[21].style.display = 'block';
            items[22].style.display = 'block';
            items[23].style.display = 'block';
            items[24].style.display = 'none';
        }
        if (txt === 'Adsense Code') {
            items[21].style.display = 'none';
            items[22].style.display = 'none';
            items[23].style.display = 'none';
            items[24].style.display = 'block';
        }
    }


    $('#edit_password_profile').on('change', function (e) {
        if (e.target.checked) {
            $('.password_profile').attr('disabled', false);
        } else {
            setTimeout(function () {
                $('.password_profile').val(' ');
            }, 1);
            setTimeout(function () {
                $('.password_profile').val('');
            }, 1);
            $('.password_profile').attr('disabled', true);
        }
    });


    function filter_course_specialization(elem) {
        $.ajax({
            url: '<?= BASE_URL . 'admin/Ajax.php/filterCourseSpecialization' ?>',
            data: {'knowledge_area_id': elem.value},
            dataType: 'json',
            beforeSend: function () {
                $(elem).prop('disabled', true);
                $('[name="specialization_id"]').prop('disabled', true);
            },
            success: function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $(elem).prop('disabled', false);
                    $('[name="specialization_id"]').html(json.specializations);
                }
            },
            complete: function () {
                $(elem).prop('disabled', false);
                $('[name="specialization_id"]').prop('disabled', false);
            }
        });
    }

</script>