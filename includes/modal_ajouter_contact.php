
<!-- contact_personne.php --> 
<div class="modal fade" id="add-contact">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Nouveau contact</h4>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="frmAddNumero">
                      <div class="row">
                        <div class="col-md-12">
                            <label for="libelle">Numéro : <strong class="text-danger">*</strong></label>
                            <input type="text" name="libelle" id="libelle" required class="form-control">
                            <input type="hidden" name="personne" value="<?=@$idp?>">
                            <input type="hidden" name="btnAddNumero" value="1">
                        </div>
                      </div>
                      
                      <div class="row">
                            <div class="col-md-12">
                            <br>
                            <button type="submit" class="btn btn-primary">
                                <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                                Enregistrer
                            </button>
                        </div>
                      </div>
                      
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
