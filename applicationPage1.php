<?php
    require 'connexion.php';
    session_start();
    if($_SESSION['user_info']['level']==2){
        $username= explode(" ",$_SESSION['user_info']['username']);
    $req= $pdo->query("SELECT * FROM etudiants WHERE Nom='".$username[0]."' AND Prenom='".$username[1]."'");
    $etudiant= $req->fetchAll();
    $req1= $pdo->query("SELECT * FROM etudiants");
    $etudiants= $req1->fetchAll();
    
    $req= $pdo->query("SELECT * FROM groupe_scolaire WHERE nom='".$etudiant[0]['groupe']."'");
    $groupe= $req->fetchAll();
    $req1= $pdo->query("SELECT * FROM groupe_scolaire");
    $groupes= $req1->fetchAll();
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Étudiant</title>
    <style>
        body {
            background: #a8a7a7;
            background: radial-gradient(circle,rgba(168, 167, 167, 1) 0%, rgba(0, 0, 0, 1) 100%);
            color: white;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
        }
        .profile {
            margin: 20px auto;
            padding: 20px;
            border: 1px solid white;
            border-radius: 10px;
            max-width: 600px;
            background-color: #1a1a1a;
        }
        .profile img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .groupe {
            max-width: 600px;
            margin-top: 30px;
            padding: 15px;
            background-color: #333;
            border-radius: 10px;
            margin-inline: auto;
        }
        .section {
            margin: 20px auto;
            padding: 20px;
            border: 1px solid white;
            border-radius: 10px;
            max-width: 600px;
            background-color: #1a1a1a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid white;
            padding: 10px;
            text-align: center;
        }
        table th {
            background-color: #333;
        }
        input{
            padding: 10px;
            margin: 5px;
            border: none;
            border-radius: 5px;
        }
        #search_box{
            width: 50%;
            margin-inline: auto;
            transition: all 0.5s ease;
            margin-block: 20px;
        }
        #search_box:hover{
            box-shadow: inset 0px 0px 10px #FF033E ;
            padding: 10px;
        }
        #search:focus{
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="profile">
        <img src="images/<?php echo $etudiant[0]['photo']; ?>" alt="Photo de l'étudiant">
        <h1>Bonjour, <?php echo $etudiant[0]['Prenom'] . ' ' . $etudiant[0]['Nom']; ?>!</h1>
    </div>
    <div class="groupe">
        <h2>Groupe : <?php echo $groupe[0]['Nom']; ?></h2>
        <p>Situation de la rencontre : <?php echo $groupe[0]['Rencontre']; ?></p>
    </div>
    </div>
    <div id="search_box">
            <input type="search" name="search" id="search" placeholder="Rechercher...">
            <script>
                const search_bars= document.querySelector('#search');
                 search_bars.addEventListener('input', async (e)=>{
                    e.preventDefault();
                    const req= await fetch(`search.php?key=${search_bars.value}`);
                    const reques= await req.json();
                    console.log(reques);
                        const tbody = document.querySelector('#body');
                        tbody.innerHTML = ''; // Clear existing rows
                    
                    let i=0
                        reques.forEach(student => {
                            const row = document.createElement('tr');
                        
                            console.log(i);
                            // ID
                            const idCell = document.createElement('td');
                            idCell.textContent = student.id;
                            row.appendChild(idCell);

                            // Photo
                            const photoCell = document.createElement('td');
                            const img = document.createElement('img');
                            img.src = `images/${student.photo}`;
                            img.alt = 'Photo de l\'étudiant';
                            img.style.width = '50px';
                            img.style.height = '50px';
                            img.style.borderRadius = '50%';
                            photoCell.appendChild(img);
                            row.appendChild(photoCell);

                            // Nom
                            const nomCell = document.createElement('td');
                            nomCell.textContent = student.Nom;
                            row.appendChild(nomCell);

                            // Prénom
                            const prenomCell = document.createElement('td');
                            prenomCell.textContent = student.Prenom;
                            row.appendChild(prenomCell);

                            // Groupe
                            const groupeCell = document.createElement('td');
                            groupeCell.textContent = student.groupe;
                            row.appendChild(groupeCell);

                            tbody.appendChild(row);
                        });
                    })
                    
            </script>
    </div>
    <div class="section">
        <h2>Liste des Étudiants</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Groupe</th>
                </tr>
            </thead>
            <tbody id="body">
                <?php 
                foreach ($etudiants as $e): ?>
                    <tr>
                        <td><?php echo $e['id']; ?></td>
                        <td>
                            <img src="images/<?php echo $e['photo']; ?>" alt="Photo de l'étudiant" 
                            style="width: 50px; height: 50px; border-radius: 50%;">
                        </td>
                        <td id="nom"><?php echo $e['Nom']; ?></td>
                        <td id="prenom"><?php echo $e['Prenom']; ?></td>
                        <td><?php echo $e['groupe']; ?></td>
                    </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="section">
        <h2>Liste des Groupes</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Rencontre</th>
                    <th>description</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($groupes as $g): ?>
                    <tr>
                        <td><?php echo $g['Nom']; ?></td>
                        <td><?php echo $g['Rencontre']; ?></td>
                        <td><?php echo $g['Description']; ?></td> 
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php }elseif($_SESSION['user_info']['level']==1){
    $req= $pdo->query("SELECT * FROM etudiants");
        $etudiant= $req->fetchAll();
        $req= $pdo->query("SELECT * FROM groupe_scolaire");
        $groupe= $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Étudiants et Groupes</title>
    <style>
        body {
            background: #a8a7a7;
            background: radial-gradient(circle,rgba(168, 167, 167, 1) 0%, rgba(0, 0, 0, 1) 100%);
            color: white;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
        }
        .section {
            margin: 20px auto;
            padding: 20px;
            border: 1px solid white;
            border-radius: 10px;
            max-width: 600px;
            background-color: #1a1a1a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid white;
            padding: 10px;
            text-align: center;
        }
        table th {
            background-color: #333;
        }
        form {
            margin-top: 20px;
        }
        input, select, button {
            padding: 10px;
            margin: 5px;
            border: none;
            border-radius: 5px;
        }
        button {
            background-color: #444;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #555;
        }
        #add-group-form {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
        #add-group-form h3 {
            width: 100%;
        }
        #search_box{
            width: 50%;
            margin-inline: auto;
            transition: all 0.5s ease;
        }
        #search_box:hover{
            box-shadow: inset 0px 0px 10px #FF033E ;
            padding: 10px;
        }
        #search:focus{
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="section">
        <h1>Bonne arrivée, <?php echo $_SESSION['user_info']['username']; ?>!</h1>
    </div>
    <div id="search_box">
            <input type="search" name="search" id="search" placeholder="Rechercher...">
            <script>
                const search_bare= document.querySelector('#search');
                 search_bare.addEventListener('input', async (e)=>{
                    e.preventDefault();
                    const req= await fetch(`search.php?key=${search_bare.value}`);
                    const reques= await req.json();
                    console.log(reques);
                        const tbody = document.querySelector('#body');
                        tbody.innerHTML = ''; // Clear existing rows
                    
                    let i=0
                        reques.forEach(student => {
                            const row = document.createElement('tr');
                        
                            console.log(i);
                            // ID
                            const idCell = document.createElement('td');
                            idCell.textContent = student.id;
                            row.appendChild(idCell);

                            // Photo
                            const photoCell = document.createElement('td');
                            const img = document.createElement('img');
                            img.src = `images/${student.photo}`;
                            img.alt = 'Photo de l\'étudiant';
                            img.style.width = '50px';
                            img.style.height = '50px';
                            img.style.borderRadius = '50%';
                            photoCell.appendChild(img);
                            row.appendChild(photoCell);

                            // Nom
                            const nomCell = document.createElement('td');
                            nomCell.textContent = student.Nom;
                            row.appendChild(nomCell);

                            // Prénom
                            const prenomCell = document.createElement('td');
                            prenomCell.textContent = student.Prenom;
                            row.appendChild(prenomCell);

                            // Groupe
                            const groupeCell = document.createElement('td');
                            groupeCell.textContent = student.groupe;
                            row.appendChild(groupeCell);

                            tbody.appendChild(row);
                        });
                    })
                    
            </script>
    </div>
    <div class="section">
        <h2>Liste des Étudiants</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Groupe</th>
                </tr>
            </thead>
            <tbody id="body">
                <?php 
                foreach ($etudiant as $e): ?>
                    <tr>
                        <td><?php echo $e['id']; ?></td>
                        <td>
                            <img src="images/<?php echo $e['photo']; ?>" alt="Photo de l'étudiant" 
                            style="width: 50px; height: 50px; border-radius: 50%;">
                        </td>
                        <td id="nom"><?php echo $e['Nom']; ?></td>
                        <td id="prenom"><?php echo $e['Prenom']; ?></td>
                        <td><?php echo $e['groupe']; ?></td>
                    </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post" action="Update_studentTable.php" enctype="multipart/form-data">
            <h3>Modifier un Étudiant</h3>
            <select name="id" required>
            <?php foreach ($etudiant as $e): ?>
                <option value="<?php echo $e['id']; ?>"><?php echo $e['id']; ?></option>
            <?php endforeach; ?>
            </select>
            <input type="text" name="Nom" placeholder="Nouveau Nom" required>
            <input type="text" name="Prenom" placeholder="Nouveau Prénom" required>
            <select name="groupe">
            <?php foreach ($groupe as $g): ?>
                <option value="<?php echo $g['Nom']; ?>"><?php echo $g['Nom']; $_SESSION[$g['Nom']]=$g['Effectif']; ?></option>
            <?php endforeach; ?>
            </select>
            <input type="file" name="photo" required>
            <input type="email" placeholder="Email..." name="email" required>
            <button type="submit" name="edit" value="Modifier">Modifier</button>
        </form>
        <form method="post" action="Update_studentTable.php" enctype="multipart/form-data">
            <h3>Ajouter un Étudiant</h3>
            <input type="text" name="Nom" placeholder="Nom" required>
            <input type="text" name="Prenom" placeholder="Prénom" required>
            <select name="groupe" required>
                <?php foreach ($groupe as $g): ?>
                    <option value="<?php echo $g['Nom']; ?>"><?php echo $g['Nom']; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="email" name="email" required placeholder="Email...">
            <input type="file" name="photo" accept="image/*" required class="file-input" required>
            <button type="submit" name="addNew" value="Ajouter" class="submit-button">Ajouter</button>
        </form>
    </div>

    <div class="section">
        <h2>Liste des Groupes</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Rencontre</th>
                    <th>description</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($groupe as $g): ?>
                    <tr>
                        <td><?php echo $g['Nom']; ?></td>
                        <td><?php echo $g['Rencontre']; ?></td>
                        <td><?php echo $g['Description']; ?></td> 
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post" action="Update_groupTable.php" id="add-group-form">
            <h3>Modifier un Groupe</h3>
            <select name="nom" required>
                <?php foreach ($groupe as $g): ?>
                    <option value="<?php echo $g['Nom']; ?>"><?php echo $g['Nom']; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="new_name" id="name" placeholder="Nouveau Nom...">
            <input type="text" name="Rencontre" placeholder="Nouvelle Rencontre" required>
            <textarea name="new_description" id="description" placeholder="Description" required></textarea>
            <button type="submit" name="update_group" value="">Modifier</button>
        </form>
    </div>
</body>
</html>
<?php }elseif ($_SESSION['user_info']['level']==0){
        if(!empty($_GET['find'])){
            $find= $_GET['find'];
            $req= $pdo->query("SELECT * FROM etudiants WHERE Nom LIKE '$find%' OR Prenom LIKE '$find%'");
            $etudiant= $req->fetchAll();
            $req= $pdo->query("SELECT * FROM groupe_scolaire");
            $groupe= $req->fetchAll();
        }
        else{
            $req= $pdo->query("SELECT * FROM etudiants");
            $etudiant= $req->fetchAll();
            $req= $pdo->query("SELECT * FROM groupe_scolaire");
            $groupe= $req->fetchAll();
        }
        
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs</title>
    <style>
        body {
            background: #a8a7a7;
            background: radial-gradient(circle,rgba(168, 167, 167, 1) 0%, rgba(0, 0, 0, 1) 100%);
            color: white;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
        }
        .section {
            margin: 20px auto;
            padding: 20px;
            border: 1px solid white;
            border-radius: 10px;
            max-width: 600px;
            background-color: #1a1a1a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid white;
            padding: 10px;
            text-align: center;
        }
        table th {
            background-color: #333;
        }
        form {
            margin-top: 20px;
        }
        input, select, button, textarea {
            padding: 10px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            transition: all 0.5s ease;
        }
        button {
            background-color: #444;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #555;
        }
        #create-group-form{
            
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            border-bottom: 1px solid white;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        #create-group-form h3 {
            width: 100%;
        }
        #add-group-form {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
        #add-group-form h3 {
            width: 100%;
        }
        #group_etud{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            width: 60%;
            border: 1px solid white;
            padding: 20px;
            margin-bottom: 20px;
            margin-inline: auto;
        }
        #mail_sender {
            width: 50%;
            margin-inline: auto;
            display: flex;
        }
        #mail_sender fieldset{
            width: 100%;
            border: 2px solid white;
            box-shadow: inset 0px 0px 10px #FF033E ;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            align-items: center;
        }
        #search_box{
            width: 50%;
            margin-inline: auto;
            transition: all 0.5s ease;
        }
        #search_box:hover{
            box-shadow: inset 0px 0px 10px #FF033E ;
            padding: 10px;
        }
        #search:focus{
            width: 50%;
        }
        .pagination a {
  color: black;
  float: left;
  padding: 8px 16px;
  text-decoration: none;
  transition: background-color .3s;
}

.pagination a.active {
  background-color: dodgerblue;
  color: white;
}
    </style>
</head>
<body>
    <div class="section">
        <h1>Bonne arrivée, monsieur l'<?php echo $_SESSION['user_info']['username']; ?>!</h1>
    </div>
    <div id="search_box">
            <input type="search" name="search" id="search" placeholder="Rechercher...">
            <script>
                const search_bar= document.querySelector('#search');
                 search_bar.addEventListener('input', async (e)=>{
                    e.preventDefault();
                    const req= await fetch(`search.php?key=${search_bar.value}`);
                    const reques= await req.json();
                    console.log(reques);
                        const tbody = document.querySelector('#body');
                        tbody.innerHTML = ''; // Clear existing rows
                    
                    let i=0
                        reques.forEach(student => {
                            const row = document.createElement('tr');
                        
                            console.log(i);
                            // ID
                            const idCell = document.createElement('td');
                            idCell.textContent = student.id;
                            row.appendChild(idCell);

                            // Photo
                            const photoCell = document.createElement('td');
                            const img = document.createElement('img');
                            img.src = `images/${student.photo}`;
                            img.alt = 'Photo de l\'étudiant';
                            img.style.width = '50px';
                            img.style.height = '50px';
                            img.style.borderRadius = '50%';
                            photoCell.appendChild(img);
                            row.appendChild(photoCell);

                            // Nom
                            const nomCell = document.createElement('td');
                            nomCell.textContent = student.Nom;
                            row.appendChild(nomCell);

                            // Prénom
                            const prenomCell = document.createElement('td');
                            prenomCell.textContent = student.Prenom;
                            row.appendChild(prenomCell);

                            // Groupe
                            const groupeCell = document.createElement('td');
                            groupeCell.textContent = student.groupe;
                            row.appendChild(groupeCell);

                            // Actions
                            const actionsCell = document.createElement('td');
                            const deleteForm = document.createElement('form');
                            deleteForm.method = 'post';
                            deleteForm.action = 'Update_studentTable.php';
                            deleteForm.style.display = 'inline';

                            const idInput = document.createElement('input');
                            idInput.type = 'hidden';
                            idInput.name = 'id';
                            idInput.value = student.id;
                            deleteForm.appendChild(idInput);

                            const deleteButton = document.createElement('button');
                            deleteButton.type = 'submit';
                            deleteButton.name = 'delete';
                            deleteButton.textContent = 'Supprimer';
                            deleteForm.appendChild(deleteButton);

                            actionsCell.appendChild(deleteForm);
                            row.appendChild(actionsCell);

                            tbody.appendChild(row);
                        });
                    })
                    
            </script>
    </div>
    <div class="section">
        <h2>Liste des Étudiants</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Groupe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="body">
                <?php 
                foreach ($etudiant as $e): ?>
                    <tr>
                        <td><?php echo $e['id']; ?></td>
                        <td>
                            <img src="images/<?php echo $e['photo']; ?>" alt="Photo de l'étudiant" 
                            style="width: 50px; height: 50px; border-radius: 50%;">
                        </td>
                        <td id="nom"><?php echo $e['Nom']; ?></td>
                        <td id="prenom"><?php echo $e['Prenom']; ?></td>
                        <td><?php echo $e['groupe']; ?></td>
                        <td>
                            <form method="post" style="display:inline;" action="Update_studentTable.php">
                                <input type="hidden" name="id" value="<?php echo $e['id']; ?>">
                                <input type="hidden" name="Nom" value="<?php echo $e['Nom']; ?>">
                                <input type="hidden" name="Prenom" value="<?php echo $e['Prenom']; ?>">
                                <button type="submit" value="Supprimer" name="delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')" value="Supprimer">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post" action="Update_studentTable.php" enctype="multipart/form-data">
            <h3>Modifier un Étudiant</h3>
            <select name="id" required>
            <?php foreach ($etudiant as $e): ?>
                <option value="<?php echo $e['id']; ?>"><?php echo $e['id']; ?></option>
            <?php endforeach; ?>
            </select>
            <input type="text" name="Nom" placeholder="Nouveau Nom" required>
            <input type="text" name="Prenom" placeholder="Nouveau Prénom" required>
            <select name="groupe">
            <?php foreach ($groupe as $g): ?>
                <option value="<?php echo $g['Nom']; ?>"><?php echo $g['Nom']; $_SESSION[$g['Nom']]=$g['Effectif']; ?></option>
            <?php endforeach; ?>
            </select>
            <input type="file" name="photo" required>
            <input type="email" placeholder="Email..." name="email" required>
            <button type="submit" name="edit" value="Modifier">Modifier</button>
        </form>
        <form method="post" action="Update_studentTable.php" enctype="multipart/form-data">
            <h3>Ajouter un Étudiant</h3>
            <input type="text" name="Nom" placeholder="Nom" required>
            <input type="text" name="Prenom" placeholder="Prénom" required>
            <input type="email" name="email" placeholder="Email..." required>
            <select name="groupe" required>
                <?php foreach ($groupe as $g): ?>
                    <option value="<?php echo $g['Nom']; ?>"><?php echo $g['Nom']; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="file" name="photo" accept="image/*" required>
            <button type="submit" name="addNew" value="Ajouter">Ajouter</button>
        </form>
    </div>
    <div class="section">
        <h2>Liste des Groupes</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Rencontre</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($groupe as $g): ?>
                    <tr>
                        <td><?php echo $g['Nom']; ?></td>
                        <td><?php echo $g['Rencontre']; ?></td>
                        <td><?php echo $g['Description']; ?></td>
                        <td>
                            <form method="post" style="display:inline;" action="Update_groupTable.php">
                                <input type="hidden" name="nom" value="<?php echo $g['Nom']; ?>">
                                <button type="submit" value="Supprimer"  name="delete_group">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post" action="Update_groupTable.php" id="create-group-form">
            <h3>Créer un Nouveau Groupe</h3>
            <input type="text" name="nom" placeholder="Nom du Groupe" required>
            <input type="text" name="Rencontre" placeholder="Rencontre" required>
            <textarea name="description" placeholder="Description"></textarea>
            <button type="submit" name="create_group" value="create">Créer</button>
        </form>
        
        <form method="post" action="Update_groupTable.php" id="add-group-form">
            <h3>Modifier un Groupe</h3>
            <select name="nom" required>
            <?php foreach ($groupe as $g): ?>
                <option value="<?php echo $g['Nom']; ?>"><?php echo $g['Nom']; ?></option>
            <?php endforeach; ?>
            </select>
            <input type="text" name="new_name" id="name" placeholder="Nouveau nom..." required>
            <input type="text" name="Rencontre" placeholder="Nouvelle Rencontre" required>
            <textarea name="new_description" placeholder="Description" required></textarea>
            <button type="submit" name="update_group" value="Modifier">Modifier</button>
        </form>
    </div>
    <div id="group_etud">
        <h2>Liste des etudiants selon leur groupe:</h2>
        <?php
             foreach($groupe as $club){
        ?>
            <table>
                <thead>
                    <tr>
                        <th colspan="4"><?=$club['Nom'] ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($etudiant as $e){
                        if($e['groupe']==$club['Nom']){
                    ?>
                        <tr>
                            <td ><?php echo $e['id']; ?></td>
                            <td>
                                <img src="images/<?php echo $e['photo']; ?>" alt="Photo de l'étudiant" 
                                style="width: 50px; height: 50px; border-radius: 50%;">
                            </td>
                            <td><?php echo $e['Nom']; ?></td>
                            <td><?php echo $e['Prenom']; ?></td>
                        </tr>
                    <?php }
                    }?>
                </tbody>
            </table>
        <?php } ?>
    </div>
    <div id="mail_sender">
        <form action="Update_groupTable" method="post">
            <fieldset>
                <legend>Envoyer un message</legend>
                <select name="nom" required>
                    <?php foreach ($groupe as $g): ?>
                        <option value="<?php echo $g['Nom']; ?>"><?php echo $g['Nom']; ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="objet" placeholder="Entrez l'objet de votre mail..." required>
                <textarea name="lettre" placeholder="Entrez le corps de votre mail..." required></textarea>
                <button type="submit" name="send_mail" value="send_mail">Evoyer...</button>
            </fieldset>
        </form>
    </div>
    <script>
    </script>
</body>
</html>
<?php } ?>
