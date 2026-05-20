/**
 * posts.js - AJAX CRUD for LaravelBlog
 */

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

const headers = {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': csrfToken,
    'Accept': 'application/json',
};

const formContainer = document.getElementById('post-form-container');
const postForm = document.getElementById('post-form');
const postsList = document.getElementById('posts-list');
const showCreateFormBtn = document.getElementById('show-create-form');
const cancelFormBtn = document.getElementById('cancel-form');
const noPostsMessage = document.getElementById('no-posts-message');

// Initialize markdown rendering - only if we have markdown on this page
document.addEventListener('DOMContentLoaded', () => {
    const el = document.querySelector('.post-body');
    if (el) {
        el.innerHTML = marked.parse(el.dataset.raw);
    }
});

// UI Helpers
function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-message');
    toastMsg.textContent = message;
    
    toast.classList.remove('translate-y-full', 'opacity-0');
    
    setTimeout(() => {
        toast.classList.add('translate-y-full', 'opacity-0');
    }, 3000);
}

function toggleForm(show = true) {
    if (show) {
        formContainer.classList.remove('hidden');
    } else {
        formContainer.classList.add('hidden');
        postForm.reset();
        document.getElementById('post-id').value = '';
        document.getElementById('form-title').textContent = 'Detail Tulisan';
    }
}

showCreateFormBtn.addEventListener('click', () => toggleForm(true));
cancelFormBtn.addEventListener('click', () => toggleForm(false));

// Create or Update Post
postForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const id = document.getElementById('post-id').value;
    const title = document.getElementById('title').value;
    const body = document.getElementById('body').value;

    const url = id ? `/post/${id}` : '/post';
    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method,
            headers,
            body: JSON.stringify({ title, body })
        });

        const data = await response.json();

        if (response.ok) {
            if (id) {
                updatePostInDOM(data.post);
            } else {
                appendPostToDOM(data.post);
            }
            toggleForm(false);
            showToast('TULISAN TERSIMPAN');
            if (noPostsMessage) noPostsMessage.remove();
        } else {
            alert(data.message || 'Kesalahan validasi');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('TERJADI KESALAHAN');
    }
});

// Edit Post (Load data)
window.editPost = async (id) => {
    try {
        const response = await fetch(`/post/${id}/edit`, { headers });
        const post = await response.json();

        if (response.ok) {
            document.getElementById('post-id').value = post.id;
            document.getElementById('title').value = post.title;
            document.getElementById('body').value = post.body;
            document.getElementById('form-title').textContent = 'Ubah Tulisan';
            toggleForm(true);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (error) {
        console.error('Error:', error);
    }
};

// Delete Post
window.deletePost = async (id) => {
    if (!confirm('Hapus tulisan ini selamanya?')) return;

    try {
        const response = await fetch(`/post/${id}`, {
            method: 'DELETE',
            headers
        });

        const data = await response.json();

        if (response.ok) {
            const postEl = document.getElementById(`post-${id}`);
            postEl.classList.add('opacity-0');
            setTimeout(() => {
                postEl.remove();
                if (postsList && postsList.children.length === 0) {
                    location.reload();
                }
            }, 300);
            showToast('TULISAN DIHAPUS');
        }
    } catch (error) {
        console.error('Error:', error);
    }
};

// DOM Manipulation
function appendPostToDOM(post) {
    const article = document.createElement('article');
    article.id = `post-${post.id}`;
    article.className = 'group pb-8 border-b-4 border-accent last:border-0 relative animate-in fade-in duration-500';
    
    article.innerHTML = `
        <div class="flex justify-between items-center mb-2">
            <div class="flex-grow pr-20">
                <a href="/post/${post.id}" class="inline-block">
                    <h2 class="text-3xl font-black text-accent leading-tight group-hover:bg-accent group-hover:text-bg-base transition-all px-2 uppercase">${post.title}</h2>
                </a>
                <p class="text-text-muted text-[11px] mt-2 uppercase tracking-[0.3em] font-black">BARU SAJA</p>
            </div>
            <div class="flex gap-6 opacity-0 group-hover:opacity-100 transition-opacity">
                <button onclick="editPost(${post.id})" class="text-accent font-black border-2 border-accent px-4 py-1 hover:bg-accent hover:text-bg-base uppercase text-[10px] tracking-widest transition-all">
                    Ubah
                </button>
                <button onclick="deletePost(${post.id})" class="text-bg-base bg-accent font-black border-2 border-accent px-4 py-1 hover:bg-bg-base hover:text-accent uppercase text-[10px] tracking-widest transition-all">
                    Hapus
                </button>
            </div>
        </div>
    `;
    
    if (postsList) {
        postsList.prepend(article);
    }
}

function updatePostInDOM(post) {
    const postEl = document.getElementById(`post-${post.id}`);
    if (postEl) {
        postEl.querySelector('h2').textContent = post.title;
        postEl.classList.add('bg-accent', 'text-bg-base');
        setTimeout(() => postEl.classList.remove('bg-accent', 'text-bg-base'), 500);
    }
}