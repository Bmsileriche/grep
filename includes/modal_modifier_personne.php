<div class="modal fade" id="edit-<?=$row['idp']?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">modification de  personne</h4>
            </div>
           
            <div class="modal-body">   <!-- style -->
                <form action="#" method="post" class="frmUpdatePersonne">
                    <div class="row">
                        <div class="col-md-5">
                            <label for="nom">Nom : <strong class="text-danger">*</strong></label>
                            <input type="text" class="form-control" name="nom" id="nom" required value="<?=$row['nom']?>" >
                            <input type="hidden" name="idp"   value="<?=$row['idp']?>" >
                        </div>
                         <div class="col-md-7">
                            <label for="prenom">Prénom(s) : </label>
                            <input type="text" class="form-control" name="prenom" id="prenom"require value="<?=$row['prenom']?>" >
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="email">Email : </label>
                            <input type="email" class="form-control" name="email" id="email" value="<?=$row['email']?>">
                        </div>
                         
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="btnUpdatePerson" value="1">
                            <button type="submit" class="btn btn-success">
                                
                                <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                                Modifier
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
