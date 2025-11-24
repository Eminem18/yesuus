$(document).ready(function(){

    $('#adminLoginForm').submit(function(e){
        e.preventDefault();
        var formData = new FormData($('#adminLoginForm')[0]);

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: base_url + "/login-match",
            type: "POST",
            data: formData,
            contentType: false,
            cache: false,
            processData:false,
            dataType:"json",
            
            success:function(res){
                if(res.status == 1) {
                    $('#adminLoginForm')[0].reset();
                    swal({
                        title: "Success",
                        text: res.msg,
                        icon: "success",
                        button: "Ok",
                    }).then(()=>{
                        window.location.href = base_url + '/dashboard';
                    });
                } else {
                    swal({
                        title: "Oops",
                        text: res.msg,
                        icon: "warning",
                        button: "Ok",
                    });
                }
            },
            error: function(xhr) {
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    $('#email_error').text(errors.email ? errors.email[0] : '');
                    $('#password_error').text(errors.password ? errors.password[0] : '');
                } else {
                    swal("Oops!", "Something went wrong.", "error");
                }
            }
        });
    });

    $('#email').on('input', function() {
        $('#email_error').text('');
    });

    $('#password').on('input', function() {
        $('#password_error').text('');
    });

});
