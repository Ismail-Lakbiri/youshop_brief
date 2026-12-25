        <?php
        session_start();
       if(isset($_SESSION['flash_message']))
        {
            $error_text = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            
            if (!empty($error_text))
                {
                echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded text-sm'>
                Erreur : Les champs sont obligatoire.
                </div>";
                }
        }