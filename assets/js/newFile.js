$(function () {
  //sweet alert
  smartAlert('Notification', 'Bienvenu', 'success', '');
  function smartAlert(title, text, icon, page) {
    swal({
      title: title,
      text: text,
      icon: icon,
      button: 'OK'
    });

    if (icon != 'succes') {
      //pas d'action
    } else {
      if (page == '') {
        history.go(1);
      } else {
        window.location.href = page + '.php';
      }

    }


  }
  btnaddPerson();
  //  btn Ajout de personne
  function btnaddPerson() {
    $("body").delegate("#frmAddPersonne", "submit", function (e) {
      e.preventDefault(); //bloque le formulaire ou le lien

      // declaration de variables
      var form = $(this).serializeArray();
      //utilistaion de ajax
      $.ajax({
        url: "partials/actions.php",
        method: "POST",
        data: form,
        dataType: "JSON",
        success: function (result) {
          if (result.code == 200) {
            smartAlert('Enregistrement', result.msg, 'success', '');
          } else {
            smartAlert('Notification', result.msg, 'error', '');
          }

        }
      }),
            ;
    });
  }
});
