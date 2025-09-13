<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Searchable Select Box Example</title>
    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select-container {
            width: 100%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Searchable Select Box Example</h1>

    <form id="shippingForm" method="POST" action="your-action-url">
        <div class="select-container">
            <select name="delid" id="delid" class="form-control select2" style="width: 100%;">
                <option value="" selected>Search by name/location/state</option>
                <?php 
                    if(isset($viewshippingfee) && count($viewshippingfee) > 0) {
                        for($i = 0; $i < count($viewshippingfee); $i++){
                            echo "<option value='".$viewshippingfee[$i]['delid']."'>".$viewshippingfee[$i]['location'].'   [N'.number_format($viewshippingfee[$i]['amount'],2)." naira only]</option>";   
                        }
                    }
                ?>
                <option value="5000" selected>5000</option>
                <option value="7000" selected>7000</option>

            </select>
        </div>
    </form>

    <p id="selectedValue">Selected Value: None</p>

    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#delid').select2({
                placeholder: "Search by name/location/state",
                allowClear: true
            });

            $('#delid').on('change', function() {
                const selectedOption = $(this).find('option:selected').text();
                $('#selectedValue').text('Selected Value: ' + selectedOption);
            });
        });
    </script>
</body>
</html>
