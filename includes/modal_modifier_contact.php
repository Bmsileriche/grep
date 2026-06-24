
<div class="modal fade" id="update-<?=$row['idnum']?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Modification de contact</h4>
            </div>
            <div class="modal-body">
                <form action="" method="post" class="frmUpdateNumero">
                      <div class="row">
                        <div class="col-md-12">
                            <label for="libelle">Numéro : <strong class="text-danger">*</strong></label>
                            <input type="text" name="libelle" id="libelle" required value="<?=$row['libelle']?>" class="form-control">
                            <input type="hidden" name="idnum" value="<?=@$row['idnum']?>">
                            <input type="hidden" name="btnUpdateNumero" value="1">
                        </div>
                      </div>
                      
                      <div class="row">
                            <div class="col-md-12">
                            <br>
                            <button type="submit" class="btn btn-success">
                                <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                                Modifier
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
