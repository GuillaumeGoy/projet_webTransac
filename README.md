# projet_webTransac

Le projet de web transactionel.

But du projet: un site de gestion d'équipe et de tournois d'esports. Ceci permet de creer et de gerer les tournois et de s'inscrire a ceux-ci avec une équipe.

Problème résolu: Il n'y a pas de site majeur qui permet de facilement voir et gerer les tournois et les joeurs.

Logiciels Requis: XAMPS(Apache, php, MariaDB/SQL)

Pour start:

1.  Avoir le stack nécessaire. Set-up le serveur Apache pour le lien(Website). Change le Doc root et le Directory pour la location du projet.
    1.5: Rajouter/changer les lignes dans le fichier d'apache avec ceci (Entre les brackets<--->)
    <------>
    Alias /website "/opt/lampp/htdocs/website"
    DocumentRoot "/opt/lampp/htdocs"
    <Directory "/opt/lampp/htdocs/website"> # # Possible values for the Options directive are "None", "All", # or any combination of: # Indexes Includes FollowSymLinks SymLinksifOwnerMatch ExecCGI MultiViews # # Note that "MultiViews" must be named _explicitly_ --- "Options All" # doesn't give it to you. # # The Options directive is both complicated and important. Please see # http://httpd.apache.org/docs/trunk/mod/core.html#options # for more information. #
    #Options Indexes FollowSymLinks # XAMPP
    Options Indexes FollowSymLinks ExecCGI Includes

        #
        # AllowOverride controls what directives may be placed in .htaccess files.
        # It can be "All", "None", or any combination of the keywords:
        #   Options FileInfo AuthConfig Limit
        #
        #AllowOverride None
        # since XAMPP 1.4:
        AllowOverride All

        #
        # Controls who can get stuff from this server.
        #
        Require all granted

    </Directory>
    <--------->

2.  Preparer la Database. Utiliser le schema provided dans /database. Import -> Schema.sql
3.  Aller sur le http://localhost/website/
