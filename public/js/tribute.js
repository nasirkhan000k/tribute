$(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).on('submit', '#tributeForm', function (e) {
        e.preventDefault();
        $.ajax({
            url: "/tribute/submit",
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                alert(response.message);
                $('#tributeForm')[0].reset();
                $('#exampleModal').modal('hide');
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        });
    });
});