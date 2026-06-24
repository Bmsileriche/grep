$(function(){
    // Utilisation du dataTables,champs de recherche
    $('#listeTable').DataTable();
    // Sweet Alert
    function smartAlert(title,text,icon,page){
        swal({
            title:title,
            text:text,
            icon:icon,
            closeOnClickOutside: false,
            button: true,
        }).then(() => {if (icon !='success') {
                // Pas d'action à faire
            } else {
                if (page == '') {
                    history.go(0);
            } else {
                window.location.href = page+'.php';
            }     
        }
    });
}
    // Btn ajout de personne
    btnAddPerson();
    function btnAddPerson() {
        $('body').delegate('#frmAddPersonne', 'submit', function(e){
            e.preventDefault(); //Bloque le lien
            // Récuperation du formulaire
            var form = $(this).serializeArray();//permet de recuperer les elements sous forme de tableau 
            // Utilisation de Ajax
            $.ajax({
                url : 'partials/actions.php',
                method : 'POST',
                data : form,
                dataType : 'JSON',
                success : function(result){
                    if (result.code == 200) {
                        smartAlert('Enregistrement',result.msg,'success','');
                    } else {
                        smartAlert('Notification',result.msg,'error','');
                    }
                }
            });
        }); 
    }

    // btn ajout de numero
    btnAddNumero();
    function btnAddNumero() {
        $('body').delegate('#frmAddNumero', 'submit', function(e){
            e.preventDefault(); //Bloque le lien
            // Récuperation du formulaire
            var form = $(this).serializeArray(); //Elle transforme les champs d’un formulaire (inputs, selects, textareas, etc.) en un tableau d’objets JSON contenant pour chaque champ :
            // Utilisation de Ajax
            $.ajax({
                url : 'partials/actions.php',
                method : 'POST',
                data : form,
                dataType : 'JSON',
                success : function(result){
                    if (result.code == 200) {
                        smartAlert('Enregistrement',result.msg,'success','');
                    } else {
                        smartAlert('Notification',result.msg,'error','');
                    }
                }
            });
        }); 
    }

    // btn modifier numero 
    btnUpdateNumero();
    function btnUpdateNumero() {
        $('body').delegate('.frmUpdateNumero', 'submit', function(e){
            e.preventDefault(); //Bloque le lien
            // Récuperation du formulaire
            var form = $(this).serializeArray();
            // Utilisation de Ajax
            $.ajax({
                url : 'partials/actions.php',
                method : 'POST',
                data : form,
                dataType : 'JSON',
                success : function(result){
                    if (result.code == 200) {
                        smartAlert('Modification',result.msg,'success','');
                    } else {
                        smartAlert('Notification',result.msg,'error','');
                    }
                }
            });
        }); 
    }
    // btn supression de données dans la base
    btnDelete();
    function btnDelete(){
        $('body').delegate('.btnDelete', 'click', function(e){
            e.preventDefault();
            // '.btnDelete'=this
            var id = $(this).attr('href');
            var table = $(this).attr('table');
            var field = $(this).attr('field');
            // demande de  comfirmation
            swal({
                title: "êtes vous sur de vouloir supprimer?",
                text: "Aucune suppression n'est revoucable!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
              })
              .then((willDelete) => {
                if (willDelete) {
                   //   appel de la fonction de suppression
                   deleteData (table,field,id);

                } else {
                  swal("La suppression  annulée.");
                }
              });
        });


    }
    // fonction de suppression
    function deleteData(table, field , value){
        $.ajax({
            url : 'partials/actions.php',
            method:'POST',
            data:{
                   btnDelete:1 ,
                   table:table ,
                   field: field ,
                   value: value
                },
                dataType:'JSON',
                success:function (result) {
                    if (result.code==200) {
                        smartAlert (result.title, result.msg, 'success' ,result.page);
                        
                    }else{
                        smartAlert ('Notification', result.msg, 'success', '');
                    }
                    
                }
        })
            

        
        
    }
    // Btn modifier personne
    btnUpdatePerson();
    function btnUpdatePerson() {
        $('body').delegate('.frmUpdatePersonne', 'submit', function(e){
            e.preventDefault(); //Bloque le lien
            // Récuperation du formulaire
            var form = $(this).serializeArray();
            // Utilisation de Ajax
            $.ajax({
                url : 'partials/actions.php',
                method : 'POST',
                data : form,
                dataType : 'JSON',
                success : function(result){
                    // console.log(result);
                    if (result.code == 200) {
                        smartAlert('Modification',result.msg,'success','');
                    } else {
                        smartAlert('Notification',result.msg,'error','');
                    }
                }
            });
        }); 
    }

    // fonction de recherche automatique
    searchPerson();
    function searchPerson(){
        //keyup 
    $('body').delegate('.search','keyup',function(e){
        e.preventDefault();
        // var search = $(this).val(); //
        var search = $('.search').val();
        // $('.resultat').html(search);

        //Utilisation d Ajax
        $.ajax({
          url:'partials/actions.php',
          method:'POST',
          data:{btnSearch:1,search:search},
          dataType:'html',
          success : function(result){
            $('.liste-personne').html(result);
          }
          
        });

    });
    }
});