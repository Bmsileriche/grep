<nav class="navbar navbar-default" role="navigation">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="#">G-REP</a>
        </div>
    
        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="#">

                <span class="glyphicon glyphicon-user" aria-hidden="true"></span>

                </a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">

                    <?=@$user['login']?> 
                        <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <!-- <li><a href="#">Profil</a></li> -->
                        <li><a href="logout.php">Se déconnecter</a></li>
                    </ul>
                </li>
            </ul>
        </div><!-- /.navbar-collapse -->
</nav>
    
<div class="container">
    
    <div class="row">
           <div class="col-md-10">
                  <ol class="breadcrumb">
                                <li>
                                    <a href="home.php" class="btn btn-danger btn-lg ">
                                        
                                        <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                                        Liste personnes
                                    </a>
                                </li>
                                <li>
                                    <a href="contact.php" class="btn btn-default btn-lg">
                                        
                                        <span class="glyphicon glyphicon-phone" aria-hidden="true"></span>
                                        Liste contacts
                                    </a>
                                </li>

                    </ol>
            </div>
                    <div class="col-md-2 text-right">
                            <!--ancre qui permet d'afficher le modal(le lien nous dirige vers madal_ajouter_personne)  -->
                        <a href="#add-person" class="btn btn-primary btn-lg" data-toggle="modal" title="Ajouter une personne">
                                <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                                ajouter personne 
                        </a>
                        
                    </div>
        </div>
    
    
</div>

    
    
    