<script>
    // 1. REPLACED: Fetch wishes from Database on load
    async function loadComments() {
        const list = document.getElementById('commentsList');
        console.log("Loading comments...");
        try {
            const response = await fetch('api.php?action=fetch');
            console.log("Fetch response status:", response.status);
            const data = await response.json();
            console.log("Fetched data:", data);

            list.innerHTML = data.map(c => `
                <div class="comment">
                    <p><strong>${c.name}:</strong> ${c.message}</p>
                    <small style="color:#999">${c.created_at}</small>
                </div>
            `).join('');
        } catch (err) { console.error("Could not load wishes", err); }
    }

    // 2. REPLACED: Save wish to Database
    async function addComment() {
        const nameInput = document.getElementById('nameInput').value; // Birthday Star's name
        const text = document.getElementById('commentText').value;
        if(!text) return;

        const payload = {
            name: nameInput || "Anonymous",
            message: text
        };
        console.log("Saving comment:", payload);

        const response = await fetch('api.php?action=save', {
            method: 'POST',
            body: JSON.stringify(payload),
            headers: { 'Content-Type': 'application/json' }
        });
        console.log("Save response status:", response.status);
        const result = await response.json();
        console.log("Save result:", result);

        document.getElementById('commentText').value = '';
        loadComments(); // Refresh list
    }

    // Call loadComments when the user enters the site
    function showBirthday() {
        const name = document.getElementById('nameInput').value;
        if(!name) return alert("Please enter a name!");
        
        document.getElementById('displayName').innerText = name;
        document.getElementById('nameEntry').style.display = 'none';
        document.getElementById('birthdayContent').style.display = 'block';
        launchFireworks();
        loadComments(); // Load from DB
    }

    // ... [Keep your existing Firework and Countdown JS] ...
</script>