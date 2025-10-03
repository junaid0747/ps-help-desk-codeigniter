//Deleting Claim
$(document).on('click', '.deleteClaim', function(){
    if(!confirm('Are you sure you want to continue?')) {
        return false;
    } else {
        let _id = $(this).data('id');
        if(_id == '') {
            $('.alert.alert-warning').removeClass('d-none').find('p.message').html('The request failed.');
            setTimeout(function() {
                $('.alert.alert-warning').addClass('d-none');
            },2000);
            return false;
        }
        else {
            let url = ROOT_URL+"admin/claims/deleteClaim/";
            $.ajax({
                url: url,
                type: 'POST',
                data: {'id': _id},
                beforeSend: function() {
                    $('#loader').removeClass('hidden')
                },
                success: function (res) {
                    var result = res;
                    if(result.response == 'success') {
                       $('.alert.alert-success').removeClass('d-none').find('p.message').html('Claim successfully deleted.');
                        setTimeout(function() {
                            window.location.href = window.location.href;
                        },2000);
                    }
                    else if(result.response == 'empty') {
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Request parameters should not be empty.');
                        setTimeout(function() {
                            $('.alert.alert-warning').addClass('d-none');
                        },2000);
                        return false;
                    }
                    else if(result.response == 'not_found') {
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('No record found.');
                        setTimeout(function() {
                            $('.alert.alert-warning').addClass('d-none');
                        },2000);
                        return false;
                    }
                    else {
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Server not responding right now.');
                        setTimeout(function() {
                            $('.alert.alert-warning').addClass('d-none');
                        },2000);
                        return false;
                    }
                },
                error: function (error) {
                    $('.alert.alert-warning').removeClass('d-none').find('p.message').html(error);
                    setTimeout(function() {
                        $('.alert.alert-warning').addClass('d-none');
                    },2000);
                    return false;
                },
                complete: function(){
                    $('#loader').addClass('hidden')
                },
            });
        }
    }
});