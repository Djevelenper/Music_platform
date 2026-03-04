
<?php 

session_start();
include 'includes/header.php';

?>

<h2>Dodaj pesmu sa videom</h2>
<form action="upload_process.php" method="POST" enctype="multipart/form-data">
    <label for="genres">Žanr:</label>
    <div class="select-container" onclick="toggleDropdown()">
        <div id="selected-genres">Odaberi žanrove...</div>
        <div class="genres-checkbox">
            <label><input type="checkbox" name="genres[]" value="Pop" onclick="limitSelection(event)"> Pop</label>
            <label><input type="checkbox" name="genres[]" value="Rock" onclick="limitSelection(event)"> Rock</label>
            <label><input type="checkbox" name="genres[]" value="Jazz" onclick="limitSelection(event)"> Jazz</label>
            <label><input type="checkbox" name="genres[]" value="Hip-Hop" onclick="limitSelection(event)"> Hip-Hop</label>
            <label><input type="checkbox" name="genres[]" value="Folk" onclick="limitSelection(event)"> Folk</label>
            <label><input type="checkbox" name="genres[]" value="Modern folk" onclick="limitSelection(event)"> Modern folk</label>
            <label><input type="checkbox" name="genres[]" value="Blues" onclick="limitSelection(event)"> Blues</label>
            <label><input type="checkbox" name="genres[]" value="Metal" onclick="limitSelection(event)"> Metal</label>
            <label><input type="checkbox" name="genres[]" value="Reggae" onclick="limitSelection(event)"> Reggae</label>
            <label><input type="checkbox" name="genres[]" value="Soul" onclick="limitSelection(event)"> Soul</label>
            <label><input type="checkbox" name="genres[]" value="Punk" onclick="limitSelection(event)"> Punk</label>
            <label><input type="checkbox" name="genres[]" value="Rnb" onclick="limitSelection(event)"> R'n'b</label>
        </div>
    </div>

    <input type="text" name="title" placeholder="Naziv pesme" required>
    <input type="number" name="price" placeholder="Cena" required>
    <input type="text" name="author" placeholder="Tekstopisac" required>
    <input type="text" name="composer" placeholder="Kompozitor" required>
    <input type="text" name="arrangement" placeholder="Aranžman" required>
    <textarea name="lyrics" placeholder="Tekst pesme" required></textarea>
    <input type="file" name="video" accept="video/*" required>
    <button type="submit">Postavi pesmu</button>
</form>



<script>
function toggleDropdown() {
    document.querySelector('.dropdown').classList.toggle('show');
}

function limitSelection(event) {
    let checkboxes = document.querySelectorAll('.genres-checkbox input[type="checkbox"]');
    let selected = Array.from(checkboxes).filter(cb => cb.checked);
    
    if (selected.length > 4) {
        alert("Možete odabrati najviše 4 žanra!");
        event.target.checked = false;
    }
    
    let selectedText = selected.map(cb => cb.value).join(", ") || "Odaberi žanrove...";
    document.getElementById("selected-genres").innerText = selectedText;
}

</script>


<?php include 'includes/footer.php'; ?>
