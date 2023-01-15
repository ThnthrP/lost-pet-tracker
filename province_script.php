<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        $('#provinces').change(function() {
            var id = $(this).val();

            if (id == "-1") {
                $('#amphures').html("<option value='-1' selected disabled>-กรุณาเลือกอำเภอ-</option>");
            } else {
                $("#divLoading").addClass("show");
                $('#amphures').html("<option value='-1' selected disabled>-กรุณาเลือกอำเภอ-</option>");
                $('#districts').html("<option value='-1' selected disabled>-กรุณาเลือกตำบล-</option>");

                $.ajax({
                    type: "POST",
                    url: "province_ajax_db.php",
                    data: 'id=' + id + '&type=amphures',
                    success: function(result) {
                        $("#divLoading").removeClass("show");
                        $('#amphures').append(result);
                    }
                });
            }
        });

        $('#amphures').change(function() {
            var id = $(this).val();

            if (id == "-1") {
                $('#districts').html("<option value='-1' selected disabled>-กรุณาเลือกตำบล-</option>");
            } else {
                $("#divLoading").addClass("show");
                $('#districts').html("<option value='-1' selected disabled>-กรุณาเลือกตำบล-</option>");
                $.ajax({
                    type: "POST",
                    url: "province_ajax_db.php",
                    data: 'id=' + id + '&type=districts',
                    success: function(result) {
                        $("#divLoading").removeClass("show");
                        $('#districts').append(result);
                    }
                });
            }
        });
    })
</script>