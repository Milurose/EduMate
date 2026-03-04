// delete_comment_ajax.js
function showToast(type, message) {
    const toastEl = document.getElementById(type + 'Toast');
    const toastBody = toastEl.querySelector('.toast-body');
    toastBody.textContent = message;
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
}

function deleteComment(commentId, button) {
    if (!confirm("Are you sure you want to delete this comment?")) return;

    const row = document.getElementById('commentRow' + commentId);
    const originalHtml = button.innerHTML;

    button.disabled = true;
    button.classList.add('btn-loading');
    button.innerHTML = 'Deleting...';
    row.classList.add('fade-out');

    fetch('delete_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `comment_id=${commentId}&csrf_token=${csrf_token}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            setTimeout(() => {
                row.remove();
                if (document.querySelectorAll('#commentsTable tr').length === 0) {
                    document.getElementById('commentsTable').innerHTML =
                        '<tr><td colspan="5" class="text-center">No comments found.</td></tr>';
                }
            }, 300);
            showToast('success', 'Comment deleted successfully');
        } else {
            throw new Error(data.error || 'Failed to delete comment');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', error.message || 'Failed to delete comment');
        button.disabled = false;
        button.classList.remove('btn-loading');
        button.innerHTML = originalHtml;
        row.classList.remove('fade-out');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('commentsTable').addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-btn') || e.target.closest('.delete-btn')) {
            const button = e.target.classList.contains('delete-btn') ? e.target : e.target.closest('.delete-btn');
            const commentId = button.getAttribute('data-comment-id');
            deleteComment(commentId, button);
        }
    });
});
