
<!-- id a ete appeler dans nav.php precisémente dans le boutton ajouter personne -->
<div class="modal fade" id="add-person">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Ajouter une personne</h4>
            </div>
            <div class="modal-body">
                <!-- id=frmAddpersonne a ete appeler dans app.js -->
                <form action="home.html" method="post" id="frmAddPersonne">
                    <div class="row">
                        <div class="col-md-5">
                            <label for="nom">Nom : <strong class="text-danger">*</strong></label>
                            <input type="text" class="form-control" name="nom" id="nom" required >
                        </div>
                         <div class="col-md-7">
                            <label for="prenom">Prénom(s) :<strong class="text-danger">*</strong> </label>
                            <input type="text" class="form-control" name="prenom" id="prenom" >
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-8">
                            <label for="email">Email :<strong class="text-danger">*</strong></label>
                            <input type="email" class="form-control" name="email" id="email">
                        </div>
                         <div class="col-md-4">
                            <label for="libelle">Téléphone : <strong class="text-danger">*</strong></label>
                            <input type="text" class="form-control" name="libelle" id="libelle" required >
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <!-- name="btnAddPerson" a ete appeler dans action.php -->
                            <input type="hidden" name="btnAddPerson" value="1">
                            <button type="submit" class="btn btn-primary">
                                
                                <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                                Enregistrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="result"></div>
                <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button> 
            </div>
        </div>
    </div>
</div>
