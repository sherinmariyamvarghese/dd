<!DOCTYPE html>
<html>
<head>
    <title>Employer Dashboard</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 70%; }
        th, td { border: 1px solid #999; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        button { padding: 6px 12px; margin: 2px; border: none; cursor: pointer; border-radius: 5px; }
        .shortlist { background-color: #4CAF50; color: white; }
        .waiting { background-color: #FFA500; color: white; }
        .discard { background-color: #FF4444; color: white; }
    </style>

    <script>
    $(document).ready(function(){
        $(".action-btn").click(function(){
            var applicantId = $(this).data("id");
            var action = $(this).data("action");
            var row = $(this).closest("tr");

            $.ajax({
                url: "update_status.php",
                type: "POST",
                data: { id: applicantId, action: action },
                success: function(response){
                    row.find(".status").text(response); // update status cell
                },
                error: function(){
                    alert("Error updating status!");
                }
            });
        });
    });
    </script>
</head>
<body>
    <h2>Employer Dashboard - Manage Applicants</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Qualification</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        include("db_connect.php");
        $result = $conn->query("SELECT * FROM applicants");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['qualification']}</td>
                <td class='status'>{$row['status']}</td>
                <td>
                    <button class='action-btn shortlist' data-id='{$row['id']}' data-action='Shortlisted'>Shortlist</button>
                    <button class='action-btn waiting' data-id='{$row['id']}' data-action='Waiting List'>Waiting</button>
                    <button class='action-btn discard' data-id='{$row['id']}' data-action='Discarded'>Discard</button>
                </td>
            </tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>
