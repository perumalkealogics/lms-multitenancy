
function open_add_tenant_type_modal(el){
    $('#tenant_type_add').modal('show');
}
function edit_tenant_type_modal(el) {
   // alert(el);
    let url = $('.tenant_type_edit').val();
    let token = $('.csrf_token').val();
    $.post(url, {_token:token, id:el}, function(data){
        console.log(data);
        $('#edit_form').html(data);
        $('#Item_Edit').modal('show');
    });
}



