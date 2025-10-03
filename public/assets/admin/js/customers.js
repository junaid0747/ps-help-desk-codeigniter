//Adding Customer Script

$(document).on('click', '#addCustomerBtn', function () {
    $("#customerFormContainer").slideDown(500).find('h6.card-title').html('Create End-user Login');
    $("#text-field-password-input").val('').focus();
    $("#text-field-email-input").val('').focus();
    $("#text-field-cutomerno-input").val('').focus();
    $("#text-field-name-input").val('').focus();
    $("#text-field-type-input").val('add');
    $("#text-field-cid-input").val('').focus();
});
$(document).on('click', '#cancelSave', function () {
    $("#customerFormContainer").slideUp(500);
    $("#text-field-password-input").val('').focus();
    $("#text-field-email-input").val('').focus();
    $("#text-field-cutomerno-input").val('').focus();
    $("#text-field-name-input").val('').focus();
    $("#text-field-type-input").val('add');
    $("#text-field-cid-input").val('').focus();
});
// Adding new Customer
// $(document).on('click', '#saveCustomer', function() {
//     let customerName        = $("#text-field-name-input").val();
//     let customerEmail       = $("#text-field-email-input").val();
//     let customerPhone       = $("#text-field-phone-input").val();
//     let customerNumber      = $("#text-field-cutomerno-input").val();
//     let customerPassword    = $("#text-field-password-input").val();
//     let customerDataType    = $("#text-field-type-input").val();
//     let customerDataID      = $("#text-field-cid-input").val();

//     if (customerName == '') {
//         $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Please enter customer name!');
//         setTimeout(function() {
//             $('.alert.alert-warning').addClass('d-none');
//         },2000);
//         return false;
//     }
//     else if (customerEmail == '') {
//         $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Please enter customer email!');
//         setTimeout(function() {
//             $('.alert.alert-warning').addClass('d-none');
//         },2000);
//         return false;
//     }
//     else if (customerNumber == '') {
//         $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Please enter customer number!');
//         setTimeout(function() {
//             $('.alert.alert-warning').addClass('d-none');
//         },2000);
//         return false;
//     }
//     else if (customerPassword == '') {
//         $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Please enter customer login password!');
//         setTimeout(function() {
//             $('.alert.alert-warning').addClass('d-none');
//         },2000);
//         return false;
//     }
//     else {
//         customerDataID = (customerDataType == 'add') ? '' : customerDataID;
//         $(this).prop('disabled', true);
//         $('img.btn-loader').removeClass('d-none');

//         // Get CSRF token

//         let url = ROOT_URL+"admin/customers/add_new_customer/";
//         $.ajax({
//             url: url,
//             type: 'POST',
//             headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
//             data: {
//                 'name': customerName, 
//                 'phone': customerPhone, 
//                 'cusnumber': customerNumber,  
//                 'email': customerEmail, 
//                 'password': customerPassword, 
//                 'type': customerDataType, 
//                 'c_id': customerDataID,

//             },
//             dataType: 'json', // Expect JSON response
//             beforeSend: function() {
//                 $('#loader').removeClass('hidden')
//             },
//             success: function (result) {
//                 if(result.response == 'success') {
//                     $('.alert.alert-success').removeClass('d-none').find('p.message').html('Customer successfully saved.');
//                     setTimeout(function() {
//                         window.location.href = window.location.href;
//                     },2000);
//                 }
//                 else if(result.response == 'empty') {
//                     $('#saveCustomer').removeAttr('disabled');
//                     $('img.btn-loader').addClass('d-none');
//                     $('.alert.alert-warning').removeClass('d-none').find('p.message').html('All form fields are required.');
//                     setTimeout(function() {
//                         $('.alert.alert-warning').addClass('d-none');
//                     },2000);
//                 }
//                 else if(result.response == 'email_exist') {
//                     $('#saveCustomer').removeAttr('disabled');
//                     $('img.btn-loader').addClass('d-none');
//                     $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Customer email already exist.');
//                     setTimeout(function() {
//                         $('.alert.alert-warning').addClass('d-none');
//                     },2000);
//                 }
//                 else if(result.response == 'number_exist') {
//                     $('#saveCustomer').removeAttr('disabled');
//                     $('img.btn-loader').addClass('d-none');
//                     $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Customer number already exist.');
//                     setTimeout(function() {
//                         $('.alert.alert-warning').addClass('d-none');
//                     },2000);
//                 }
//                 else {
//                     $('#saveCustomer').removeAttr('disabled');
//                     $('img.btn-loader').addClass('d-none');
//                     $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Server not responding.');
//                     setTimeout(function() {
//                         $('.alert.alert-warning').addClass('d-none');
//                     },2000);
//                 }
//             },
//             error: function (xhr, status, error) {
//                 $('#saveCustomer').removeAttr('disabled');
//                 $('img.btn-loader').addClass('d-none');
//                 $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Error: ' + xhr.responseText);
//                 setTimeout(function() {
//                     $('.alert.alert-warning').addClass('d-none');
//                 },2000);
//             },
//             complete: function() {
//                 $('#loader').addClass('hidden')
//             },
//         });
//     }
// });


$(document).on('click', '#saveCustomer', function (e) {
    e.preventDefault();

    let customerName = $("#text-field-name-input").val().trim();
    let customerEmail = $("#text-field-email-input").val().trim();
    let customerPhone = $("#text-field-phone-input").val().trim();
    let customerNumber = $("#text-field-cutomerno-input").val().trim();
    let customerPassword = $("#text-field-password-input").val().trim();
    let customerDataType = $("#text-field-type-input").val();
    let customerDataID = $("#text-field-cid-input").val();

    // Validation
    if (!customerName) return showAlert('Please enter customer name!');
    if (!customerEmail) return showAlert('Please enter customer email!');
    // if (!customerNumber) return showAlert('Please enter customer number!');
    if (!customerPassword) return showAlert('Please enter customer login password!');

    $(this).prop('disabled', true);
    $('img.btn-loader').removeClass('d-none');

    // Send request
    $.ajax({
        url: ROOT_URL + "admin/customers/add_new_customer",
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            name: customerName,
            phone: customerPhone,
            cusnumber: customerNumber,
            email: customerEmail,
            password: customerPassword,
            type: customerDataType,
            c_id: (customerDataType === 'add') ? '' : customerDataID
        },
        dataType: 'json',
        beforeSend: function () {
            $('#loader').removeClass('hidden');
        },
        complete: function () {
            $('#loader').addClass('hidden');
        },
        success: function (response) {
            $('#saveCustomer').prop('disabled', false);
            $('img.btn-loader').addClass('d-none');

            if (response.status === 'success') {
                showSuccess('Customer successfully saved.');
                setTimeout(() => location.reload(), 2000);
            } else if (response.status === 'error') {
                let errorMessages = Array.isArray(response.errors) ?
                    response.errors.join('<br>') :
                    response.message || 'Something went wrong!';
                showAlert(errorMessages);
            }
        },
        error: function (xhr, status, error) {
            $('#saveCustomer').prop('disabled', false);
            $('img.btn-loader').addClass('d-none');
            console.error('AJAX Error:', error);
            showAlert('An unexpected error occurred.');
        }
    });


    function showAlert(message) {
        $('.alert.alert-warning').removeClass('d-none').find('p.message').html(message);
        setTimeout(() => {
            $('.alert.alert-warning').addClass('d-none').find('p.message').html('');
        }, 2500);
        return false;
    }

    function showSuccess(message) {
        $('.alert.alert-success').removeClass('d-none').find('p.message').html(message);
        setTimeout(() => {
            $('.alert.alert-success').addClass('d-none').find('p.message').html('');
        }, 2500);
    }
});


$(document).on('click', '.editCustomer', function () {
    let _id = $(this).data('id');
    if (_id == '') {
        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('The request failed.');
        setTimeout(function () {
            $('.alert.alert-warning').addClass('d-none');
        }, 2000);
        return false;
    } else {
        let url = ROOT_URL + "admin/getCustomer/";
        $.ajax({
            url: url,
            type: 'POST',
            data: { 'id': _id },
            beforeSend: function () {
                $('#loader').removeClass('hidden')
            },
            success: function (res) {
                let result = res; // or use res directly
                if (result.response === 'success') {
                    $("#customerFormContainer").slideDown(500).find('h6.card-title').html('Update Customer Login Data');
                    $("#text-field-name-input").val(result.data.name).focus();
                    $("#text-field-email-input").val(result.data.email).focus();
                    $("#text-field-cutomerno-input").val(result.data.number).focus();
                    $("#text-field-password-input").val(result.data.password).focus();
                    $("#text-field-type-input").val('update');
                    $("#text-field-cid-input").val(_id);

                    $('.mdc-text-field.mdc-text-field--outlined')
                        .addClass('mdc-text-field--focused')
                        .find('.mdc-notched-outline.mdc-notched-outline--upgraded')
                        .addClass('mdc-notched-outline--notched');

                    $('.mdc-text-field.mdc-text-field--outlined')
                        .find('label.mdc-floating-label')
                        .addClass('mdc-floating-label--float-above');
                }
                else if (result.response === 'empty') {
                    $('.alert.alert-warning').removeClass('d-none').find('p.message').html('No customer found.');
                } else {
                    $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Server not responding right now.');
                }

                setTimeout(() => {
                    $('.alert.alert-warning').addClass('d-none');
                }, 2000);
            },

            error: function (error) {
                $('.alert.alert-warning').removeClass('d-none').find('p.message').html(error);
                setTimeout(function () {
                    $('.alert.alert-warning').addClass('d-none');
                }, 2000);
                return false;
            },
            complete: function () {
                $('#loader').addClass('hidden')
            },
        });
    }
});

$(document).on('click', '.deleteCustomer', function () {
    let _this = $(this);
    let msg = "Are you sure you want to continue?";
    let is_claims = _this.data('claims');
    let _id = _this.data('id');

    if (is_claims > 0 && is_claims != '0') {
        msg = "This customer has some complaints. If you delete, those complaints will also be deleted. Are you sure?";
    }

    if (!_id) {
        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('The request failed.');
        setTimeout(() => $('.alert.alert-warning').addClass('d-none'), 2000);
        return;
    }

    Swal.fire({
        title: 'Are you sure?',
        text: msg,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            let url = ROOT_URL + "admin/Customers/deleteCustomer/";
            $.ajax({
                url: url,
                type: 'POST',
                data: { 'id': _id },
                beforeSend: function () {
                    $('#loader').removeClass('hidden')
                },
                success: function (res) {
                    let result = res;
                    if (result.response === 'success') {
                        Swal.fire('Deleted!', 'Customer successfully deleted.', 'success');
                        setTimeout(() => window.location.href = window.location.href, 2000);
                    } else {
                        let message = 'Server not responding right now.';
                        if (result.response === 'empty') message = 'Request parameters should not be empty.';
                        else if (result.response === 'not_found') message = 'No record found related with customer.';
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html(message);
                        setTimeout(() => $('.alert.alert-warning').addClass('d-none'), 2000);
                    }
                },
                error: function (error) {
                    $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Something went wrong.');
                    setTimeout(() => $('.alert.alert-warning').addClass('d-none'), 2000);
                },
                complete: function () {
                    $('#loader').addClass('hidden')
                }
            });
        }
    });
});


$(document).on('click', '.enableCustomer', function () {
    let msg = "Are you sure you want to continue?";
    if (!confirm(msg)) {
        return false;
    } else {
        let _id = $(this).data('id');
        if (_id == '') {
            $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Invalid customer.');
            setTimeout(function () {
                $('.alert.alert-warning').addClass('d-none');
            }, 2000);
            return false;
        } else {
            let url = ROOT_URL + "admin/Customers/enableCustomer/";
            $.ajax({
                url: url,
                type: 'POST',
                data: { 'id': _id },
                beforeSend: function () {
                    $('#loader').removeClass('hidden')
                },
                success: function (res) {
                    var result = res; // Already a JSON object
                    if (result.response == 'success') {
                        $('.alert.alert-success').removeClass('d-none').find('p.message').html('Customer successfully deleted.');
                        setTimeout(function () {
                            window.location.href = window.location.href;
                        }, 2000);
                    }
                    else if (result.response == 'empty' || result.response == 'not_found') {
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('No record found.');
                        setTimeout(function () {
                            $('.alert.alert-warning').addClass('d-none');
                        }, 2000);
                        return false;
                    }
                    else {
                        $('.alert.alert-warning').removeClass('d-none').find('p.message').html('Server not responding right now.');
                        setTimeout(function () {
                            $('.alert.alert-warning').addClass('d-none');
                        }, 2000);
                        return false;
                    }
                },
                error: function (error) {
                    $('.alert.alert-warning').removeClass('d-none').find('p.message').html(error);
                    setTimeout(function () {
                        $('.alert.alert-warning').addClass('d-none');
                    }, 2000);
                    return false;
                },
                complete: function () {
                    $('#loader').addClass('hidden')
                },
            });
        }
    }
});