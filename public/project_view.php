<!DOCTYPE html>
<html lang="en">

<head>
    <title>Page View</title>
    <script>
    document.getElementsByClassName("want-to-keep-uuid").forEach(element => {
      element.href += window.location.search;
    });
    </script>
</head>

<body>
    <a class="want-to-keep-uuid" href="main_menu.php"><button>Back</button></a>
    <hr>
    <?php
    require_once "../src/lib/db.php";
    list($id) = sscanf($_GET["id"], "%d");
    $uuid = $_GET["uuid"];

    if (is_null($uuid) || is_null($id)) {
        echo "Please go back and retry again";
        die;
    }

    $user_projects = db()->execute_query(
        "SELECT Projects.* FROM Sessions " .
            "JOIN Projects ON Sessions.user_id = Projects.user_id " .
            "WHERE Sessions.id = UUID_TO_BIN(?)",
        [$uuid]
    )->fetch_all(MYSQLI_ASSOC);

    $current_project = null;

    foreach ($user_projects as $key => $row) {
        if ($row["id"] == $id) {
            $current_project = $row;
            unset($user_projects[$key]);
            break;
        }
    }

    printf(
        "<p>Project Title: %s</p>\n" .
            "<p>Project Description: %s</p>\n" .
            "<p>Project is_public: %s</p><hr>",
        $current_project["title"],
        $current_project["description"],
        $current_project["is_public"]
    );


    echo "Other Projects: ";
    echo "<ul shape='circle'>";
    foreach ($user_projects as $row) {
        printf(
            "<li><a onclick=\"window.location.search = change_page_to_another_id(window.location , %d)\">%s</a></li>",
            $row["id"],
            $row["title"]
        );
    }
    echo "</ul>";
    ?>
</body>

</html>