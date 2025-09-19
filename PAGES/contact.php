<?php
include '../LEAD/header.php';
include '../LEAD/menu.php';
?>
    <main>
        <div class="main">
          <h1>Contactez Nous pour plus d'informations</h1>
          <form class="contact-form">
            <div>
              <label for="nom">Nom</label>
              <input type="text" id="nom" name="nom" required>
            </div>
            <div>
              <label for="email">Email</label>
              <input type="email" id="email" name="email" required>
            </div>
            <div>
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn"><i class="bi bi-send"></i> Envoyer</button>
          </form>
      </div>
    </main>;



<?php
include '../LEAD/footer.php';
?>
