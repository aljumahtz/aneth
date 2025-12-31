# Birthday Celebration Database Setup

## Installation & Setup Instructions

### Step 1: Copy Files to XAMPP
1. Copy the `birthday_celebration` folder to `C:\xampp\htdocs\`
2. You should have this structure:
   ```
   C:\xampp\htdocs\birthday_celebration\
   ├── aneth.html (or index.php with your HTML)
   ├── database.php
   ├── setup_database.sql
   ├── index.php
   └── api/
       ├── add_comment.php
       ├── get_comments.php
       ├── add_reaction.php
       ├── get_reactions.php
       └── like_comment.php
   ```

### Step 2: Create the Database
1. Start XAMPP (Apache & MySQL)
2. Open phpMyAdmin: http://localhost/phpmyadmin/
3. Go to "SQL" tab and paste the contents of `setup_database.sql`
4. Click "Go" to execute the SQL script
5. The database `birthday_celebration` will be created with all tables

### Step 3: Update Your HTML File
Replace these functions in your `aneth.html` file with the database-connected versions:

#### Add this to the `<script>` section:
```javascript
const API_BASE = './api';

// Load comments from database
function loadCommentsFromDB(filter = 'all') {
    fetch(`${API_BASE}/get_comments.php?filter=${filter}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                comments = data.comments.map(c => ({
                    ...c,
                    id: c.id,
                    likes: c.likes
                }));
                renderComments();
            }
        })
        .catch(error => console.error('Error:', error));
}

// Load reactions from database
function loadReactionsFromDB() {
    fetch(`${API_BASE}/get_reactions.php`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Object.entries(data.reactions).forEach(([emoji, count]) => {
                    reactions[emoji] = count;
                });
                updateReactionCounts();
            }
        })
        .catch(error => console.error('Error:', error));
}

// Update addComment to use database
function addComment() {
    const name = document.getElementById('commentName').value.trim();
    const text = document.getElementById('commentText').value.trim();
    const emoji = document.getElementById('commentEmoji').value;
    
    if (name === '' || text === '') {
        alert('Please fill in both your name and message!');
        return;
    }
    
    // Send to database
    fetch(`${API_BASE}/add_comment.php`, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({name, text, emoji})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('commentName').value = '';
            document.getElementById('commentText').value = '';
            loadCommentsFromDB(); // Reload comments
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update addReaction to use database
function addReaction(btn, emoji) {
    fetch(`${API_BASE}/add_reaction.php`, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({emoji})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const countSpan = btn.querySelector('.reaction-count');
            countSpan.textContent = data.count;
            btn.classList.add('clicked');
            setTimeout(() => btn.classList.remove('clicked'), 500);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update likeComment to use database
function likeComment(id) {
    fetch(`${API_BASE}/like_comment.php`, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({comment_id: id})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCommentsFromDB(); // Reload comments
        }
    })
    .catch(error => console.error('Error:', error));
}

// Load data when birthday content is shown
function showBirthday() {
    const name = document.getElementById('nameInput').value.trim();
    if (name === '') {
        alert('Please enter a name!');
        return;
    }
    
    document.getElementById('displayName').textContent = name;
    document.getElementById('nameEntry').style.display = 'none';
    document.getElementById('birthdayContent').style.display = 'block';
    
    startAutomaticFireworks();
    
    // Load database data
    loadCommentsFromDB();
    loadReactionsFromDB();
    
    const music = document.getElementById('birthdayMusic');
    music.play().catch(() => {
        console.log('Auto-play prevented. Click the button to play music.');
    });
}

// Helper function to update reaction counts
function updateReactionCounts() {
    document.querySelectorAll('.reaction-btn').forEach(btn => {
        const emoji = btn.textContent.charAt(0);
        const countSpan = btn.querySelector('.reaction-count');
        if (reactions[emoji]) {
            countSpan.textContent = reactions[emoji];
        }
    });
}
```

### Step 4: Access Your Site
- Navigate to: `http://localhost/birthday_celebration/aneth.html`
- Or if using index.php: `http://localhost/birthday_celebration/`

## Database Schema

### Comments Table
- `id` - Primary key
- `name` - Visitor's name (50 chars max)
- `text` - Comment text
- `emoji` - Selected emoji
- `created_at` - Timestamp
- `likes` - Like count
- `ip_address` - Visitor's IP
- `user_agent` - Browser info

### Reactions Table
- `id` - Primary key
- `emoji` - Unique emoji identifier
- `count` - Number of reactions
- `updated_at` - Last update timestamp

### Birthday Info Table
- `id` - Primary key
- `name` - Celebrant's name
- `date_created` - Date the page was created
- `total_views` - Page view count

## Testing
1. Open the page in your browser
2. Add comments - they should save to the database
3. Click reactions - they should increment in the database
4. Refresh the page - your data should persist

## Troubleshooting
- If you get a "connection failed" error, check that:
  - MySQL is running in XAMPP
  - Database name matches (birthday_celebration)
  - Username is "root" with no password
- If tables don't exist, re-run the SQL setup script in phpMyAdmin
- Check the browser console (F12) for any JavaScript errors

## Security Notes
- Always validate and sanitize input on the server side (already implemented)
- Consider adding CSRF tokens for production
- Implement rate limiting to prevent spam
- Add admin panel to moderate comments if needed
