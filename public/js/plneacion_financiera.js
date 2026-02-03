filtro_planeacion = function(){
    let pathReport = ''
    let host = window.location.protocol + "//" + window.location.host;
        pathReport +=host;
    
    console.log(pathReport);
    let OriginPath = pathReport+'/informes/planeacion-financiera';
    let empresa_id = $('#empresa_id').val();
    let ano_id = $('#ano_id').val();
    if(empresa_id === '' || empresa_id === undefined){
        toastr.error('Debes seleccionar una empresa');return
    }

    if(ano_id === '' || ano_id === undefined){
        toastr.error('Debes seleccionar un año');return
    }
    let redirect_path = OriginPath+'?empresa_id='+empresa_id+'&ano='+ano_id;
    console.log(redirect_path)
    window.location.href =   OriginPath+'?empresa_id='+empresa_id+'&ano='+ano_id;

}

guarda_meta = function(mes, resp, tipo) {
    console.log(mes, resp)
    let form_req = new FormData();
    form_req.append('mes', mes);
    form_req.append('ano', $("#ano_id").val());
    form_req.append('empresa_id', $("#empresa_id").val());
    form_req.append('resp',resp);
    form_req.append('tipo',tipo);
    showLoader()
    $.ajax({
        processData: false,
        contentType: false,
        data: form_req,
        type: 'POST', // http method
        url: `/api/informe/guardar-planeacion`, // the endpoint
        // handle a successful response
        success: function (response) {
            if(response.code == 200){
                location.reload()
            }
            
        },
        // handle a non-successful response
        error: function (response) {
            hideLoader()
        },
    });


    //showLoader()
}


guarda_costo_meta = function(mes, resp) {
    console.log(mes, resp)
}


showLoader = function(){
    $(".preloader").height(1000);
    $("#logoLoader").show();
    $("#logo_risk").show();
}

hideLoader = function(){
    $(".preloader").height(0);
    $("#logoLoader").hide();
    $("#logo_risk").hide();
}