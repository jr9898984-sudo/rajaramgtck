$(document).ready(function () {

    if($('#company_entity_id')!=undefined)
    {
        $('#company_id').change(function () {
            var companyId = $(this).val();
            $('#company_entity_id').empty().append('<option value="">Select a Company Entity</option>');

            if (companyId) {
                $.ajax({
                    url: '/get-company-entities/' + companyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        if (data.length > 0) {
                            $.each(data, function (key, value) {
                                $('#company_entity_id').append('<option value="' + value.company_entity_id + '">' + value.entity_name + '</option>');
                            });
                        } else {
                            alert('We don\'t have any entity names for this company.');
                        }
                    },
                    error: function () {
                        alert('Error retrieving company entities.');
                    }
                });
            }
        });
    }

});
