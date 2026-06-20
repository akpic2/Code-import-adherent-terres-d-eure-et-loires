<?php

add_shortcode('creer_tous_adherents_actuels_v2', function () {

    // Sécurité : seul un admin peut exécuter
    if (! current_user_can('manage_options')) {
        return '<p style="color:red;">Accès refusé. Connecte-toi en admin.</p>';
    }

    if (! function_exists('update_field')) {
        return '<p style="color:red;">ACF n\'est pas actif.</p>';
    }

    // Protection : on n'exécute le shortcode qu'une seule fois par chargement de page
    static $deja_execute = false;
    if ($deja_execute) {
        return '<p>Shortcode déjà exécuté dans cette page.</p>';
    }
    $deja_execute = true;

    $adherents = array(

        // Adhérent #1 : Au potager de Diane
        array(
            'id_source'            => '1',
            'titre'                => 'Au potager de Diane',
            'type'                 => 'Producteur / Boutique de produits du terroir / Site marchand',
            'image_url'            => 'https://www.terres-eure-et-loir.fr/administration/documents/membres/1/1_onglet_1.jpg',
            'description_courte'   => 'Installés depuis octobre 2015, nous cultivons, dans notre exploitation maraîchère, une grande variété de fruits et légumes de saison, cueillis à maturité pour un maximum de saveurs, et dans le respect',
            'site_web'             => 'https://radiograndciel.fr/podcast/le-potager-de-diane/',
            'facebook'             => 'http://www.facebook.com/lepotagerdediane/',
            'notre_production'     => '<p>Installés depuis octobre 2015, nous cultivons, dans notre exploitation maraîchère, une grande variété de fruits et légumes de saison, cueillis à maturité pour un maximum de saveurs, et dans le respect de l\'environnement. Nous cultivons plus de 80 légumes différents sur les 4 saisons.</p><p>Vous pouvez retrouvez nos fruits et légumes au détail dans notre boutique à la ferme ou sous forme de paniers à récupérer en points relais.</p><p>Nous proposons également des paniers garnis de produits Terres d\'Eure-et-Loir.</p><p>Découvrez leur entreprise à travers l\'émission Terres d\'Eure-et-Loir avec Radio Grand Ciel.</p>',
            'nos_produits'         => '<p>Voici les fruits et légumes que vous pouvez retrouver :</p><ul><li>Légumes printemps/été : artichauts, salades, blettes, radis rose, concombres (lisses et épineux), tomates, courgettes (vertes et jaunes, rondes), aubergines (noires et anciennes) poivrons, poivrons doux des landes, haricots verts, petits pois, carottes nouvelles, pommes de terre nouvelles, oignons blancs, épinards, basilic, coriandre, persil, ciboulette, menthe</li><li>Légumes automne / hiver : mâche, choux blancs et rouges, choux de Bruxelles, choux-fleurs, choux frisés, chou kale, chou Romanesco, brocolis, céleri rave et branche, navets boule d\'or et violes, potirons, potimarrons, pâtissons, butternut, courges Betty Blue, courge Shiatsu, poireaux, épinards, fenouil, endives, radis noir, radis red meat, radis blanc japonais, panais, betteraves, pommes de terre.</li><li>Fruits printemps/été : fraises, framboises, groseilles, mûres, rhubarbe, melons, pastèques, figues, prunes, cerises, pêches et abricots.</li><li>Fruits automne / hiver : Pommes, poires, kaki, nashi, noix.</li></ul><p>Voici les produits transformés avec nos fruits et légumes que vous pouvez retrouver :</p><ul><li>Sauce tomates</li><li>Ratatouille</li><li>Courgettes à la Provençale</li><li>Sirop de cassis</li><li>Confitures de rhubarbe, abricots et fruits rouges</li><li>Gelée de cassis, groseilles</li></ul>',
            'infos_pratiques'      => '<p>Où trouver nos produits ?</p><ul><li>Boutique à la ferme :</li><li>lundi et mardi : 15h à 19h,</li><li>mercredi, jeudi et vendredi : 9h à 12h30 et 15h à 19h</li><li>samedi : 9h à 12h30.</li><li>Marché de Nogent le Roi le samedi matin</li><li>Vente de paniers à la sortie des GARES :</li><li>Houilles Carrières-sur-Seine (mardi de 16h30 à 19h30),</li><li>Sartrouville (mardi de 16h30 à 19h30),</li><li>Montfort-L\'Amaury-Méré (mardi de 16h30 à 19h30),</li><li>Versailles-Chantiers (mardi de 16h30 à 19h30),</li><li>Rambouillet (jeudi de 16h30 à 19h30),</li><li>Epernon (jeudi de 16h30 à 19h30)</li><li>En points relais (liste sur le site internet)</li><li>Dans votre entreprise</li></ul><p>Adresse : 1 rue des Fontaines, 28210 Le Boullay-Thierry</p><p>Téléphone : 06 20 51 72 53</p><p>Horaires d\'ouverture :</p><ul><li>lundi et mardi de 15h à 19h</li><li>mercredi, jeudi et vendredi de 9h à 12h30 puis de 15h à 19h</li><li>samedi de 9h à 12h30</li><li>fermé le dimanche</li></ul>',
            'adresse'              => '1 rue des Fontaines, 28210 Le Boullay-Thierry',
            'telephone'            => '06 20 51 72 53',
            'email'                => '',
            'horaires'             => '',
        ),
        // Adhérent #12 : A la Ferme du Colombier
        array(
            'id_source'            => '12',
            'titre'                => 'A la Ferme du Colombier',
            'type'                 => 'Producteur',
            'image_url'            => 'https://www.terres-eure-et-loir.fr/administration/documents/membres/12/12_onglet_1.jpg',
            'description_courte'   => 'Experts de la pomme de terre depuis 1992. La Ferme du Colombier se trouve à Digny en Eure-et-Loir, au carrefour des terroirs de la Beauce, du Perche et du Thymerais, une région de transition au sol agraire riche.',
            'site_web'             => 'https://radiograndciel.fr/podcast/la-ferme-du-colombier/',
            'facebook'             => 'http://www.facebook.com/fermeducolombier28/',
            'notre_production'     => '<p><b>Experts de la pomme de terre depuis 1992</b><br>La Ferme du Colombier se trouve à Digny en Eure-et-Loir, au carrefour des terroirs de la Beauce, du Perche et du Thymerais, une région de transition au sol agraire riche. C\'est sans doute ce sol qui donne toutes ses caractéristiques de goût et de stabilité des produits de la Ferme du Colombier.<br>Chaque parcelle est identifiée pour ses qualités propices à la réalisation de chaque type de pomme de terre. Plus de richesse en fer, en eau, en potassium… sont des éléments déterminants pour chaque variété.<br>Nous avons fait le choix de distribuer directement nos pommes de terre dès 1992, dans une logique de circuit court. Aujourd\'hui, grâce à la variété et à la qualité de ses produits, la Ferme du Colombier a acquis la confiance de chefs réputés en Île-de-France, dans les Pays de Loire et en région Centre. Les GMS (grandes et moyennes surface) distribuant les pommes de terre de la ferme sont sélectionnées pour leur approche terroir de proximité. Les chefs apprécient particulièrement la logique "Finition de confiance" qui apporte un gain de temps considérable en cuisine.</p><p>Découvrez notre entreprise à travers l\'émission Terres d\'Eure-et-Loir avec Radio Grand Ciel.</p>',
            'nos_produits'         => '<p>- Pommes de terre lavées et non lavées conditionnées en filet de 2,5kg, 5kg, 10kg et carton de 12,5kg.<br>- Pommes de terre crues sous vide conditionnées en sachet de 5kg.</p><p>- Oignon jaune en filet de 5kg</p><p>Production en partenariat avec O d\'Alice - SARL Ferme de Mandres, LA FERME DU VERGER, Les 3 P\'tits Cornichons, la Ferme de Pitheaux et Ferme d\'Orvilliers pour les pommes de terre Bio.</p><p><b><u>Naturelle dans chaque préparation pour le particulier</u></b><br>La Ferme du Colombier distribue une partie de ses produits en GMS à destination du grand public avec une large gamme de variétés pour chaque type d\'usage et pour le plus grand plaisir des consommateurs.<br>Nos différentes variétés :<br>- Chair ferme blanche : Annabelle, Celtiane, Allians (pommes vapeurs, sautées, gratin dauphinois, tartiflette, raclette…)<br>- Chair ferme rouge : Franceline, Chérie (mêmes utilisations que chair ferme blanche)<br>- Consommation courante : Agata, Nazca (frites, purées, soupes et pommes au four)</p><p>- Oignon jaune</p><p><b><u>Épluchée et conditionnée sous vide, la pomme de terre conserve sa naturalité</u></b><br>Crues, épluchées, entières ou découpées sous différentes finitions et mises sous vide, nos pommes de terre sont prêtes à cuire et s\'intègrent rapidement dans la chaîne naturelle de préparation en cuisine du chef restaurateur.<br>Sa finition réalisée en cuisine vous permet d\'intégrer avec raison son appellation "fait maison".</p><p>- Retrouvez aussi nos Frites prêtes à cuire dans les distributeurs automatiques Terres d\'Eure et Loir à Theuville et Billancelles.</p>',
            'infos_pratiques'      => '<p>Où trouver nos produits ?<br>- Vente à la ferme du lundi au vendredi de 8h00 à 12h30 et de 13h30 à 17h00<br>- Dans les restaurants et traiteurs Terres d\'Eure-et-Loir<br>- Dans des enseignes de GMS en Eure-et-Loir : à Chartres, Barjouville, Mainvilliers, Chateaudun, Bonnevalle, Nogent le Rotrou. Nous consulter.<br>- Chez les restaurateurs et traiteurs du département : nous consulter.</p><p>- Chez nos partenaires Terres d\'Eure et Loir ayant un distributeur automatique a la ferme.</p>',
            'adresse'              => '1 Grouasleux, 28250 Digny',
            'telephone'            => '06 84 96 62 63',
            'email'                => '',
            'horaires'             => '',
        ),
        // Adhérent #171 : La Brouette
        array(
            'id_source'            => '171',
            'titre'                => 'La Brouette',
            'type'                 => 'Boutique de produits du terroir',
            'image_url'            => 'https://www.terres-eure-et-loir.fr/administration/documents/membres/174/174_onglet_1.jpg',
            'description_courte'   => 'La Brouette regroupe des producteurs et commercialise leurs produits fermiers issus de l\'agriculture biologique.',
            'site_web'             => 'https://greenyellow-pelican-115890.builder-preview.com/',
            'facebook'             => 'https://www.facebook.com/labrouettepaysanne/',
            'notre_production'     => '<p>La Brouette regroupe des producteurs et commercialise leurs produits fermiers issus de l\'agriculture biologique.</p><p>L\'objectif est de permettre aux consommateurs de s\'approvisionner en produits locaux et bio, en direct des producteurs.</p><p>La Brouette est un magasin collectif porté par 5 fermes associées :</p><ul><li>Guillaume Lesage, éleveur de vaches Salers</li><li>Germain Baubion, producteur de légumes de plein champ</li><li>La Ferme Van Der Heyden, éleveur de volailles et d\'oeufs</li><li>La Ferme d\'Orvilliers, producteur de céréales, farines et pains</li><li>Domaine Le Chenot, producteur de céréales, huiles et oléagineux</li></ul>',
            'nos_produits'         => '<ul><li>Baïo pour ses jus, pétillants et cidre bio</li><li>Delabonne pour ses bières bio</li><li>Ferme d\'Orvilliers pour ses farines, pains, quinoa, brioche bio</li><li>La Fabrique aux légumes pour ses tartinades, soupes et coulis bio</li><li>Les Joviettes pour ses pâtes bio</li><li>Les Potagers de l\'Ascanne pour ses légumes bio</li><li>Les Vaches de Fadainville pour ses produits laitiers bio</li><li>Saveurs de Nos Terres pour ses légumes secs bio</li></ul>',
            'infos_pratiques'      => '<p>Adresse : 11 rue du Télégraphe, 28410 Broué</p><p>Téléphone : 02 34 69 58 05</p><p>Horaires :</p><p>Du mardi au vendredi de 14h à 19h30</p><p>Samedi de 9h à 18h</p>',
            'adresse'              => '11 rue du Télégraphe, 28410 Broué',
            'telephone'            => '02 34 69 58 05',
            'email'                => '',
            'horaires'             => 'Du mardi au vendredi de 14h à 19h30 / Samedi de 9h à 18h',
        ),
        // Adhérent #94 : ACHERES FERME - HALLAY Benoît et Sophie
        array(
            'id_source'            => '94',
            'titre'                => 'ACHERES FERME - HALLAY Benoît et Sophie',
            'type'                 => 'Producteur',
            'image_url'            => 'https://www.terres-eure-et-loir.fr/administration/documents/membres/94/94_onglet_1.jpg',
            'description_courte'   => 'Producteur de pommes de terre et oignons jaunes.',
            'site_web'             => 'http://www.linkedin.com/company/terresdeureetloir',
            'facebook'             => 'http://www.facebook.com/TerresdEureetLoir/',
            'notre_production'     => '<p>Producteur de pommes de terre et oignons jaunes.</p><p>Conditionnés à la ferme.</p><p>Culture raisonnée.</p>',
            'nos_produits'         => '<ul><li>Pommes de terre</li></ul><p>Variétés : agata, monalisa, charlotte, amandine, annabelle, maryline, rosabelle et franceline.</p><ul><li>Oignons jaunes</li></ul>',
            'infos_pratiques'      => '<p>Où trouver nos produits ? Nous consulter</p>',
            'adresse'              => '1 rue Saint Brice – Achères, 28170 Tremblay-les-Villages',
            'telephone'            => '06 87 74 17 71',
            'email'                => '',
            'horaires'             => '',
        ),
        // Adhérent #67 : Association l'Abeille Eurélienne
        array(
            'id_source'            => '67',
            'titre'                => 'Association l\'Abeille Eurélienne',
            'type'                 => 'Producteur',
            'image_url'            => 'https://www.terres-eure-et-loir.fr/administration/documents/membres/67/67_onglet_1.jpg',
            'description_courte'   => 'L\'association qui a pour but de former les débutants aux bonnes pratiques apicoles dispose d\'un rucher-école à Sours sur la RN154 en face du Lycée agricole de la Saussaye.',
            'site_web'             => 'http://www.abeille-eurelienne.fr/',
            'facebook'             => 'http://www.facebook.com/TerresdEureetLoir/',
            'notre_production'     => '<p>L\'association qui a pour but de former les débutants aux bonnes pratiques apicoles dispose d\'un rucher-école à Sours sur la RN154 en face du Lycée agricole de la Saussaye.</p>',
            'nos_produits'         => '<p>Nous vendons notre miel aux adhérents et sur les marchés locaux pour entretenir le rucher et participer au fonctionnement de l\'association :</p><ul><li>Miel de fleurs de printemps</li><li>Miel de fleurs d\'été</li></ul>',
            'infos_pratiques'      => '<p>Vente au rucher-école :</p><ul><li>le mercredi matin, de 9h à 12h ;</li><li>le samedi après-midi, de 13h30 à 17h.</li></ul><p>Autres points de vente :</p><ul><li>Localie à Bonville ;</li><li>marchés ponctuels, nous consulter.</li></ul>',
            'adresse'              => '2 rue Louis Isambert, 28630 Sours',
            'telephone'            => '02 37 25 70 28',
            'email'                => '',
            'horaires'             => '',
        ),
    );

    $out  = '<div style="background:#f5efe6;padding:24px;border-radius:8px;font-family:Arial, sans-serif;max-width:1100px;">';
    $out .= '<h2 style="color:#2C2A26;">🚀 Création en masse de ' . count($adherents) . ' adhérents</h2>';
    $compteur_success = 0;
    $compteur_echec   = 0;
    $details          = array();

    foreach ($adherents as $adh) {
        $existant = get_page_by_title($adh['titre'], OBJECT, 'adherent');
        if ($existant) {
            $compteur_echec++;
            $details[] = array(
                'titre'  => $adh['titre'],
                'status' => 'skip',
                'msg'    => 'Existe déjà (ID ' . $existant->ID . ')',
            );
            continue;
        }

        $content = '<p>' . esc_html($adh['description_courte']) . '</p>';
        if (! empty($adh['site_web'])) {
            $content .= '<p><strong>Site web :</strong> <a href="' . esc_url($adh['site_web']) . '" target="_blank">' . esc_html($adh['site_web']) . '</a></p>';
        }
        if (! empty($adh['facebook'])) {
            $content .= '<p><strong>Facebook :</strong> <a href="' . esc_url($adh['facebook']) . '" target="_blank">' . esc_html($adh['facebook']) . '</a></p>';
        }

        $post_id = wp_insert_post(array(
            'post_title'   => $adh['titre'],
            'post_content' => $content,
            'post_excerpt' => $adh['description_courte'],
            'post_status'  => 'publish',
            'post_type'    => 'adherent',
            'post_author'  => get_current_user_id(),
        ), true);

        if (is_wp_error($post_id)) {
            $compteur_echec++;
            $details[] = array(
                'titre'  => $adh['titre'],
                'status' => 'error',
                'msg'    => $post_id->get_error_message(),
            );
            continue;
        }

        update_field('field_6a183ff550e41', array(
            'field_6a1840bc50e43' => $adh['notre_production'],
        ), $post_id);

        update_field('field_6a184141cecce', array(
            'field_6a184153ceccf' => $adh['nos_produits'],
        ), $post_id);

        update_field('field_6a1841778b747', array(
            'field_6a1841898b748' => $adh['infos_pratiques'],
            'field_6a2bae587b0c8' => $adh['adresse'],
            'field_6a2bae6d7b0c9' => $adh['telephone'],
            'field_6a2bae927b0ca' => $adh['email'],
            'field_6a2baea27b0cb' => $adh['horaires'],
        ), $post_id);

        $compteur_success++;
        $details[] = array(
            'titre'  => $adh['titre'],
            'status' => 'success',
            'msg'    => 'Créé ID ' . $post_id,
        );
    }

    $out .= '<div style="background:#fff;padding:20px;border-radius:6px;margin-top:16px;">';
    $out .= '<h3>📊 Récapitulatif</h3>';
    $out .= '<ul style="font-size:16px;">';
    $out .= '<li><strong style="color:#2d8f2d;">✅ Créés avec succès : ' . $compteur_success . '</strong></li>';
    $out .= '<li><strong style="color:#d04040;">❌ Échecs / doublons : ' . $compteur_echec . '</strong></li>';
    $out .= '<li>Total traités : ' . count($adherents) . '</li>';
    $out .= '</ul>';
    $out .= '</div>';
    $out .= '<h3 style="margin-top:24px;">📋 Détails</h3>';
    $out .= '<table style="border-collapse:collapse;width:100%;background:#fff;font-size:13px;">';
    $out .= '<tr style="background:#e8dbc7;"><th style="padding:8px;border:1px solid #d9c9b3;text-align:left;">Adhérent</th><th style="padding:8px;border:1px solid #d9c9b3;text-align:left;">Statut</th><th style="padding:8px;border:1px solid #d9c9b3;text-align:left;">Détails</th></tr>';
    foreach ($details as $d) {
        $couleur = $d['status'] === 'success' ? '#2d8f2d' : ($d['status'] === 'skip' ? '#e0a020' : '#d04040');
        $icone   = $d['status'] === 'success' ? '✅' : ($d['status'] === 'skip' ? '⏭️' : '❌');
        $out .= '<tr>';
        $out .= '<td style="padding:6px;border:1px solid #d9c9b3;">' . esc_html($d['titre']) . '</td>';
        $out .= '<td style="padding:6px;border:1px solid #d9c9b3;color:' . $couleur . ';">' . $icone . ' ' . esc_html($d['status']) . '</td>';
        $out .= '<td style="padding:6px;border:1px solid #d9c9b3;">' . esc_html($d['msg']) . '</td>';
        $out .= '</tr>';
    }
    $out .= '</table>';
    $out .= '<p style="margin-top:20px;color:#6b6660;font-size:13px;"><em>⚠️ Désactive ce snippet maintenant pour éviter les doublons.</em></p>';
    $out .= '</div>';

    return $out;
});
