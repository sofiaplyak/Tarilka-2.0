<!DOCTYPE html>
<html>
  <head>
      <title>Create a Tarilka database</title>
  </head>
  <body>
    <?php
      include 'db_connect.php'; 

      $conn = new mysqli($servername, $username, $password);

      $db_name = "tarilka_db";

        //drop database if exists
        $sql = "DROP DATABASE IF EXISTS $db_name;";
        if ($conn->query($sql) === TRUE) {
          echo "Tarilka database created successfully<br>";
        }else{
          echo "There are some issues: " . $conn->error;
        }


        //creating the database
        $sql = "CREATE DATABASE $db_name;";
        if($conn->query($sql) === TRUE) {
          echo "Tarilka database was created successfully<br>";
        }else {
          echo "There were some issues with creating a database: " . $conn->error;
        }

        $conn->close();

        $conn = new mysqli("sofiiaproject", "root", "", $db_name);

        //check if everything is okay with the connection
        if($conn->connect_error){
          die("Connection was interupted: " . $conn->connect_error);
        }

        //creating the users table
        $sql = "CREATE TABLE users (
          id            INT AUTO_INCREMENT PRIMARY KEY,
          full_name     VARCHAR(120) NOT NULL,
          email         VARCHAR(190) NOT NULL UNIQUE,
          phone         VARCHAR(30)  NULL,
          password_hash VARCHAR(255) NOT NULL,
          avatar VARCHAR(255) NULL,
          role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
          created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;";

        if($conn->query($sql) === TRUE) {
          echo "Users table was created successfully<br>";
        }else{
          echo "There was an issue creating a table: " . $conn->error;
        }


        //creating the services table
          $sql = "CREATE TABLE services (
          id          INT AUTO_INCREMENT PRIMARY KEY,
          title       VARCHAR(150) NOT NULL,
          description TEXT         NULL,
          sort_order INT NOT NULL DEFAULT 0,
          image_path  VARCHAR(255) NULL
        ) ENGINE=InnoDB;";

        if($conn->query($sql) === TRUE) {
          echo "Services table was created successfully<br>";
        }else{
          echo "There was an issue creating a table: " . $conn->error;
        }

        //creating menu_categories table
        $sql = "CREATE TABLE menu_categories (
          id         INT AUTO_INCREMENT PRIMARY KEY,
          name       VARCHAR(100) NOT NULL,
          sort_order INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB;";

        if($conn->query($sql) === TRUE) {
          echo "Menu categories table was created successfully<br>";
        }else{
          echo "There was an issue creating a table: " . $conn->error;
        }

        //creating menu_items table
        $sql = "CREATE TABLE menu_items (
          id            INT AUTO_INCREMENT PRIMARY KEY,
          category_id   INT NOT NULL,
          name          VARCHAR(150)  NOT NULL,
          description   TEXT          NULL,
          price         DECIMAL(8,2)  NOT NULL,
          image_path    VARCHAR(255)  NULL,
          allergens_tmp  VARCHAR(255) NULL,
          is_available  TINYINT(1)    NOT NULL DEFAULT 1,
          CONSTRAINT fk_menu_items_category
            FOREIGN KEY (category_id) REFERENCES menu_categories(id)
            ON UPDATE CASCADE ON DELETE RESTRICT,
          INDEX idx_menu_items_category (category_id)
        ) ENGINE=InnoDB;";

        if($conn->query($sql) === TRUE) {
          echo "Menu items table was created successfully<br>";
        }else{
          echo "There was an issue creating a table: " . $conn->error;
        }
        //allergens tabel
        $sql = "CREATE TABLE allergens (
          id INT AUTO_INCREMENT PRIMARY KEY,
          name VARCHAR(50) NOT NULL UNIQUE
          ) ENGINE=InnoDB;";

          if($conn->query($sql) === TRUE) {
            echo "Allergens table was created successfully<br>";
          }else{
            echo "There was an issue creating a table: " . $conn->error;
          }


          //link table for allergenes and menu_items
          $sql = " CREATE TABLE menu_item_allergens (
            menu_item_id INT NOT NULL,
            allergen_id  INT NOT NULL,
            PRIMARY KEY (menu_item_id, allergen_id),
            CONSTRAINT fk_mia_item
              FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
              ON UPDATE CASCADE ON DELETE CASCADE,
            CONSTRAINT fk_mia_allergen
              FOREIGN KEY (allergen_id) REFERENCES allergens(id)
              ON UPDATE CASCADE ON DELETE CASCADE
          ) ENGINE=InnoDB;";

          if($conn->query($sql) === TRUE) {
            echo "Link table was created successfully<br>";
          }else{
            echo "There was an issue creating a table: " . $conn->error;
          }

        //customer still can do bookings without a user account
        //creating bookings table 
        $sql = "CREATE TABLE bookings (
          id          INT AUTO_INCREMENT PRIMARY KEY,
          user_id     INT NULL,
          service_id  INT NULL,
          full_name   VARCHAR(120) NOT NULL,
          email       VARCHAR(190) NOT NULL,
          phone       VARCHAR(30)  NULL,
          event_date  DATE         NOT NULL,
          guest_count INT          NOT NULL DEFAULT 1,
          venue       VARCHAR(255) NULL,
          notes       TEXT         NULL,
          status      ENUM('pending', 'confirmed', 'cancelled', 'completed') NOT NULL DEFAULT 'pending',
          created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
          CONSTRAINT fk_bookings_user
            FOREIGN KEY (user_id) REFERENCES users(id)
            ON UPDATE CASCADE ON DELETE SET NULL,
          CONSTRAINT fk_bookings_service
            FOREIGN KEY (service_id) REFERENCES services(id)
            ON UPDATE CASCADE ON DELETE SET NULL,
          INDEX idx_bookings_user (user_id),
          INDEX idx_bookings_service (service_id),
          INDEX idx_bookings_event_date (event_date)
        ) ENGINE=InnoDB;";

        if($conn->query($sql) === TRUE) {
          echo "Bookings table was created successfully<br>";
        }else{
          echo "There was an issue creating a table: " . $conn->error;
        }


        //creating booking_items table
        $sql = "CREATE TABLE booking_items (
          id           INT AUTO_INCREMENT PRIMARY KEY,
          booking_id   INT NOT NULL,
          menu_item_id INT NOT NULL,
          quantity     INT NOT NULL DEFAULT 1,
          CONSTRAINT fk_booking_items_booking
            FOREIGN KEY (booking_id) REFERENCES bookings(id)
            ON UPDATE CASCADE ON DELETE CASCADE,
          CONSTRAINT fk_booking_items_menu_item
            FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
            ON UPDATE CASCADE ON DELETE RESTRICT,
          INDEX idx_booking_items_booking (booking_id),
          INDEX idx_booking_items_menu_item (menu_item_id)
        ) ENGINE=InnoDB;";

        if($conn->query($sql) === TRUE) {
          echo "Booking items table was created successfully<br>";
        }else{
          echo "There was an issue creating a table: " . $conn->error;
        }


        //creating contact_messages table
        $sql = "CREATE TABLE contact_messages (
          id         INT AUTO_INCREMENT PRIMARY KEY,
          name       VARCHAR(120) NOT NULL,
          email      VARCHAR(190) NOT NULL,
          message    TEXT         NOT NULL,
          created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;";

        if($conn->query($sql) === TRUE) {
          echo "Booking items table was created successfully<br>";
        }else{
          echo "There was an issue creating a table: " . $conn->error;
        }

        //insering into menu_categories table
          $sql = "INSERT INTO menu_categories (name, sort_order) VALUES
                  ('Starters', 1),
                  ('Main dishes', 2),
                  ('Desserts', 3),
                  ('Drinks', 4);";

        if($conn->query($sql) === TRUE) {
          echo "Menu categories entries were created successfully<br>";
        }else{
          echo "There was an issue with inserting the values: " . $conn->error;
        }

        //insering into menu_items table
        $sql = "INSERT INTO menu_items (category_id, name, description, price, allergens_tmp, is_available, image_path) VALUES

          -- Starters (1)
          (1, 'Tomato Bruschetta', 'Toasted ciabatta with diced tomato, basil and balsamic glaze.', 5.50, 'gluten', 1, 'img/tomato_bruschetta_drawing.jpg'),
          (1, 'Caprese Skewers', 'Cherry tomato, mozzarella and basil with pesto drizzle.', 6.00, 'dairy,nuts', 1, 'img/caprese_skewers_drawing.jpg'),
          (1, 'Smoked Salmon Blini', 'Mini buckwheat pancakes with smoked salmon and dill cream cheese.', 7.50, 'fish,dairy,gluten,eggs', 1, 'img/salmon_blini_drawing.jpg'),
          (1, 'Wild Mushroom Arancini', 'Crispy risotto balls with garlic aioli.', 6.50, 'gluten,dairy,eggs', 1,'img/arancini_drawing.jpg'),
          (1, 'Roasted Butternut Squash Soup', 'Creamy soup served with warm bread roll.', 5.95, 'dairy,gluten,celery', 1, 'img/butternut_soup.jpg'),
          (1, 'Prawn Cocktail', 'Prawns in Marie Rose sauce on baby gem lettuce.', 8.00, 'shellfish,eggs', 1, 'img/prawn_cocktail.jpg'),
          (1, 'Lettuce wraps with sticky chicken', 'honeyed chicken thighs in crisp Little Gem lettuce cups, garnished with a scatter of sesame seeds and a hint of fresh red chilli', 8.99, 'sesame,soy,gluten', 1, 'img/lettuce_wraps.jpg'),
          (1, 'Steak Tartare', 'finely chopped, mixed with various add-ons such as pickles, served with a raw egg and dijon mustard', 10.50, 'eggs,mustard,sulphites', 1, 'img/steak_tartare.jpg'),
          (1, 'Italian scotch olives', 'this recipe from Italian restaurant Luca sees olives rolled them in sausage meat and breadcrumbs before frying.', 6.50,'gluten,eggs', 1, 'img/scotch_olives.jpg'),
          (1, 'Grilled peaches with burrata', 'crispy peaches with hoemade buratta and rosmarine accomplishement', 9.99, 'dairy', 1, 'img/peaches_buratta.jpg'),
          (1, 'Fig and goat''s cheese filo parcels', 'crunchy filo-baked fresh figs stuffed with peppered goat''s cheese.', 11.50, 'gluten,dairy', 1, 'img/fig_goatcheese.jpg'),
          (2, 'Herb-Roasted Chicken Supreme', 'Served with creamy mash and seasonal vegetables.', 18.50, 'dairy', 1, 'img/herb_roasted_chicken.jpg'),
          (2, 'Slow-Braised Beef Short Rib', 'Red wine jus, roast potatoes and glazed carrots.', 24.00, 'celery,sulphites', 1, 'img/beef_rib.jpg'),
          (2, 'Pan-Seared Salmon', 'Lemon butter sauce with new potatoes and asparagus.', 21.00, 'fish,dairy', 1, 'img/pan_seared_salmon.jpg'),
          (2, 'Wild Mushroom Risotto', 'Arborio rice with parmesan and truffle oil.', 16.50, 'dairy,celery', 1, 'img/mushroom_risotto.jpg'),
          (2, 'Vegetable Moussaka', 'Layers of aubergine, courgette and tomato under a light bechamel.', 15.50, 'dairy,gluten', 1, 'img/veg_mousakka.jpg'),
          (2, 'Lamb Tagine', 'Slow-cooked lamb with apricots, couscous and flaked almonds.', 22.50, 'gluten,nuts', 1, 'img/lamb_tagine.jpg'),
          (2, 'Spinach and Ricotta Cannelloni', 'Baked in tomato sauce with mozzarella.', 15.00, 'gluten,dairy,eggs', 1, 'img/spinach_canelonni.jpg'),
          (2, 'Double-Stack Mushroom and Chicken Cheeseburger', 'that''s a burger made from a blend of ground meat and vegetables (usually mushrooms)—out of sustainability concerns', 16.99, 'gluten,dairy,eggs', 1, 'img/cheeseburger.jpg'),
          (2, 'Grilled Pork Spareribs with Barbecue Sauce', 'the temperature never crosses 300°F—an intentional limit that results in soft, juicy, and flavor-packed ribs',24.50, 'mustard,soy,sulphites', 1, 'img/pork_ribs.jpg'),
          (2, 'Fish Tacos al Pastor', 'A potent chile marinade adds lots of flavor before the fillets hit the grill, and a do-ahead pineapple salsa is the perfect finishing touch.', 21.99, 'fish,gluten,sulphites', 1, 'img/fish_tacos.jpg'),
          (2, 'Mast Biryani', 'It''s packed full of a rainbow of colors, flavors, and textures, from spiced paneer, chickpeas, and tomatoes to roasted beets, sweet potatoes, and a citrusy coconut and cilantro sauce', 25.85, 'dairy', 1, 'img/mast_biryani.jpg'),
          (2, 'Local Shrimps With Basil Risotto', 'There''s just something about the caramelized crust and meaty interior of shrimps that makes them the perfect protein', 20.85, 'shellfish,dairy,sulphites,celery', 1, 'img/shrimp_basil_risotto.jpg'),
          (3, 'Classic Tiramisu', 'Mascarpone cream, espresso-soaked sponge and cocoa.', 6.50, 'dairy,eggs,gluten', 1, 'img/tiramisu.jpg'),
          (3, 'Sticky Toffee Pudding', 'Warm date sponge with toffee sauce and vanilla cream.', 6.50, 'dairy,eggs,gluten', 1, 'img/sticky_tofee_pudding.jpg'),
          (3, 'Lemon Posset', 'Silky lemon cream with shortbread.', 5.50, 'dairy,gluten', 1, 'img/lemon_posset.jpg'),
          (3, 'Dark Chocolate Fondant', 'Molten centre with berry compote.', 7.00, 'dairy,eggs,gluten', 1, 'img/fondant.jpg'),
          (3, 'Fresh Fruit Platter', 'Seasonal fruit selection, dairy-free and gluten-free.', 5.00, NULL, 1, 'img/fruit_platter.jpg'),
          (3, 'Mauritian coconut flan', 'A staple at every Mauritian gathering, coconut flan evokes a sense of home and family', 6.50, 'dairy,eggs', 1, 'img/coconut_flan.jpg'),
          (3, 'Hazelnut meringues with chantilly cream', 'Toasted hazelnuts bring a sweet and nutty depth to these meringues, topped with creamy vanilla chantilly cream', 7.50, 'nuts,eggs,dairy', 1, 'img/hazelnut_meringue.jpg'),
          (3, 'Madeleine ''baba''', 'Our variation of rum baba that''s made with spiced rum and added special spices to make the taste unforgettable', 8.50, 'gluten,eggs,dairy', 1, 'img/baba.jpg'),
          (3, 'Baked figs with amaretto', 'Jammy figs are roasted with amaretto in this warming autumnal dessert', 5.50, 'nuts', 1, 'img/fig_amaretto.jpg'),
          (3, 'Poached pears with chocolate sauce', 'A fancy dessert idea that makes the most of Williams pears, smooth dark chocolate sauce and pedro ximénez sherry',5.50, 'dairy,soy,sulphites', 1, 'img/pear_chocolate.jpg'),
          (4, 'Still and Sparkling Water', 'Jug service per table.', 1.50, NULL, 1, 'img/water.jpg'),
          (4, 'Freshly Squeezed Orange Juice', 'Served chilled.', 3.00, NULL, 1, 'img/orange_juice.jpg'),
          (4, 'Tea and Coffee Service', 'Filter coffee, espresso, and a selection of teas.', 3.50, 'dairy', 1, 'img/tea_coffee.jpg'),
          (4, 'Elderflower Spritz (Non-Alcoholic)', 'Elderflower cordial, soda and fresh mint.', 4.00, NULL, 1, 'img/eldeflower_spritz.jpg'),
          (4, 'House Red or White Wine', 'Per glass.', 6.50, 'sulphites', 1, 'img/red_white_wine.jpg'),
          (4, 'Prosecco', 'Per glass, ideal for toasts.', 7.00, 'sulphites', 1, 'img/prosecco.jpg'),
          (4, 'Mojito', 'Dating back to 16th-century Cuba, the Mojito — made from rum, lime, mint, and sugar — was supposedly consumed for medicinal purposes.', 10.85, NULL, 1, 'img/mojito.jpg'),
          (4, 'Manhattan', 'The classic Manhattan is two parts whiskey, one part sweet vermouth, and bitters.', 11.50, 'sulphites', 1, 'img/manhattan.jpg'),
          (4, 'Gimlet', 'The simple and refreshing Gimlet is made with gin, lime juice, and sugar', 10.50, NULL, 1, 'img/gimlet.jpg'),
          (4, 'Corpse Reviver', 'The absinthe, gin, Lillet blanc, and orange liqueur cocktail that was used for ''reviving a corpse,'' so basically it was a drink to cure a hangover.', 12.25, 'sulphites', 1, 'img/corspe_reviver.jpg'),
          (4, 'Mai Tai', 'The Mai Tai is made with rum, orange curaçao, orgeat (almond syrup), and lime juice and is one of the most famous tiki cocktails in the world', 12.25, 'nuts', 1, 'img/mai_tai.jpg'),
          (4, 'Rum Old Fashioned', 'The Old Fashioned is about as classic a cocktail as you can find. It uses the same formula as the first recorded cocktail over 200 years ago, which is spirit, sugar, water, and bitters',11.50, NULL, 1, 'img/rum_old_fashioned.jpg'),
          (4, 'Bellini', 'The wine cocktail is made with Prosecco and white peach purée, giving it a light and refreshing taste that''s perfect for brunch', 10.50, 'sulphites', 1, 'img/bellini.jpg');";


          if($conn->query($sql) === TRUE) {
            echo "Menu items entries were created successfully<br>";
          }else{
            echo "There was an issue with inserting the values: " . $conn->error;
          }

          //insering into services
          $sql ="INSERT INTO services (title, description, sort_order) VALUES
            ('Plated Dinner',  'Guests receive individualy plated meals. Elegant but more expensive. ', 1),
            ('Buffet Style',    'Guests serve themselves from a variety of dishes. More budget-friendly and flexible.', 2),
            ('Family-Style',     'Large platters of food are placed on tables for sharing. Encourages interaction. Can make your family dishes for extra fee.', 3),
            ('Food Station', 'Live cooking stations e.g. pasta, tacos, carving sation, adds a fun, interactive touch. Price depends on the number of guests.', 4),
            ('Cocktail Reception', 'Small bites and hors d''oeuvres passed around. Perfect for a casual or modern event.',5 ),
            ('Breakfast Catering', 'Pastries, fruits, egss, coffee, and juice for morning events.', 6),
            ('Boxed Lunches', 'Pre-packaged meals with sandwiches, salads, or wraps - great for training sessions or seminars', 7),
            ('Drop-Off Catering', 'Prepared meals delivered and set up without staff', 8);";

          if($conn->query($sql) === TRUE) {
            echo "Services entries were created successfully<br>";
          }else{
            echo "There was an issue with inserting the values: " . $conn->error;
          }



          //filling the allergens table
          $sql = "INSERT INTO allergens (name) VALUES
                    ('gluten'),('dairy'),('eggs'),('nuts'),('peanuts'),('soy'),('fish'),('shellfish'),('sesame'),('celery'),('mustard'),('sulphites');";
          
          if($conn->query($sql) === TRUE) {
            echo "Allergens entries were created successfully<br>";
          }else{
            echo "There was an issue with inserting the values: " . $conn->error;
          }


         //add values to the link table
            $sql = "INSERT INTO menu_item_allergens (menu_item_id, allergen_id)
                    SELECT mi.id, a.id
                    FROM menu_items mi
                    JOIN allergens a
                      ON FIND_IN_SET(a.name, mi.allergens_tmp) > 0";

            if ($conn->query($sql) === TRUE) {
                echo "Link table entries were created successfully (" . $conn->affected_rows . " rows)<br>";
                $conn->query("ALTER TABLE menu_items DROP COLUMN allergens_tmp;");
            } else {
                echo "There was an issue filling the link table: " . $conn->error . "<br>";
            }

            $conn->close();
                      
          
          
    ?>
  </body>
</html>


