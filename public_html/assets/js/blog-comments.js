(() => {
    const section = document.querySelector('.fd-comments-section');
    if (!section) return;

    const articleSlug = section.dataset.articleSlug || '';
    const apiUrl = (path, query = '') => `/portal/api/index.php?path=${encodeURIComponent(path)}${query ? `&${query}` : ''}`;
    const list = section.querySelector('#fd-comments-list');
    const count = section.querySelector('#fd-comments-count');
    const form = section.querySelector('#fd-comment-form');
    const message = section.querySelector('#fd-comment-message');
    const startedAt = form.elements.form_started_at;
    let serverTimeOffset = 0;
    const currentTime = () => Date.now() + serverTimeOffset;
    let formStartedAt = Date.now();
    startedAt.value = String(formStartedAt);
    let adminCsrf = '';
    let commentsLoadId = 0;

    const request = async (path, options = {}) => {
        const headers = { Accept: 'application/json' };
        if (options.body) {
            headers['Content-Type'] = 'application/json';
            if (adminCsrf) headers['X-CSRF-Token'] = adminCsrf;
        }
        const response = await fetch(apiUrl(path, options.query), {
            method: options.body ? 'POST' : 'GET',
            credentials: 'same-origin',
            headers,
            body: options.body ? JSON.stringify(options.body) : undefined
        });
        let data;
        try {
            data = await response.json();
        } catch {
            throw new Error('The comment service returned an unexpected response.');
        }
        if (!response.ok || data.ok === false) {
            throw new Error(data.message || 'Unable to complete that request.');
        }
        return data;
    };

    const element = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    };

    const formatDate = (timestamp) => {
        const date = new Date(Number(timestamp));
        if (Number.isNaN(date.getTime())) return '';
        return date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
    };

    const makeReplyEditor = (commentId) => {
        const box = element('div', 'fd-admin-reply-editor');
        const input = element('textarea');
        input.placeholder = 'Write your reply as FineDots...';
        input.maxLength = 5000;
        input.setAttribute('aria-label', 'Write your reply as FineDots');
        const actions = element('div', 'fd-admin-reply-actions');
        const publish = element('button', '', 'Publish Reply');
        publish.type = 'button';
        const cancel = element('button', '', 'Cancel');
        cancel.type = 'button';
        cancel.addEventListener('click', () => box.remove());
        publish.addEventListener('click', async () => {
            const reply = input.value.trim();
            if (!reply) {
                input.focus();
                return;
            }
            publish.disabled = true;
            try {
                const result = await request('admin/blog-comments/reply', { body: { id: commentId, reply } });
                message.textContent = result.message;
                message.classList.add('is-success');
                await loadComments();
            } catch (error) {
                message.textContent = error.message;
                message.classList.remove('is-success');
            } finally {
                publish.disabled = false;
            }
        });
        actions.append(publish, cancel);
        box.append(input, actions);
        return box;
    };

    const renderReply = (reply) => {
        const wrapper = element('div', 'fd-comment-reply');
        const meta = element('div', 'fd-comment-meta');
        meta.append(
            element('span', 'fd-comment-name', 'FineDots'),
            element('span', 'fd-admin-badge', 'Admin'),
            element('time', 'fd-comment-date', formatDate(reply.published_at))
        );
        wrapper.append(meta, element('p', 'fd-comment-text', reply.comment_text));
        return wrapper;
    };

    const renderComment = (comment) => {
        const wrapper = element('article', 'fd-comment');
        const meta = element('div', 'fd-comment-meta');
        meta.append(
            element('span', 'fd-comment-name', comment.visitor_name),
            element('time', 'fd-comment-date', formatDate(comment.published_at))
        );
        wrapper.append(meta, element('p', 'fd-comment-text', comment.comment_text));

        if (adminCsrf) {
            const adminActions = element('div', 'fd-admin-comment-actions');
            const replyButton = element('button', 'fd-admin-reply-button', 'Reply');
            replyButton.type = 'button';
            replyButton.addEventListener('click', () => {
                const existing = adminActions.querySelector('.fd-admin-reply-editor');
                if (existing) {
                    existing.remove();
                    return;
                }
                adminActions.append(makeReplyEditor(comment.id));
            });
            adminActions.append(replyButton);
            wrapper.append(adminActions);
        }

        if (comment.replies && comment.replies.length) {
            const replies = element('div', 'fd-comment-replies');
            comment.replies.forEach((reply) => replies.append(renderReply(reply)));
            wrapper.append(replies);
        }
        return wrapper;
    };

    async function loadComments() {
        const loadId = ++commentsLoadId;
        list.textContent = 'Loading comments…';
        try {
            const result = await request('comments/list', { query: `slug=${encodeURIComponent(articleSlug)}` });
            if (loadId !== commentsLoadId) return;
            count.textContent = `${result.count} ${result.count === 1 ? 'comment' : 'comments'}`;
            list.replaceChildren();
            if (!result.comments.length) {
                list.append(element('p', 'fd-comments-empty', 'Be the first to comment'));
                return;
            }
            result.comments.forEach((comment) => list.append(renderComment(comment)));
        } catch (error) {
            if (loadId !== commentsLoadId) return;
            list.replaceChildren(element('p', 'fd-comments-empty fd-comment-error', error.message));
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        message.textContent = '';
        message.classList.remove('is-success');
        const name = form.elements.name.value.trim();
        const comment = form.elements.comment.value.trim();
        if (!name) {
            message.textContent = 'Please enter your name.';
            form.elements.name.focus();
            return;
        }
        if (!comment) {
            message.textContent = 'Please enter your comment.';
            form.elements.comment.focus();
            return;
        }
        const submit = form.querySelector('[type="submit"]');
        submit.disabled = true;
        try {
            const result = await request('comments/submit', {
                body: {
                    article_slug: articleSlug,
                    name,
                    email: form.elements.email.value.trim(),
                    comment,
                    website: form.elements.website.value,
                    form_started_at: form.elements.form_started_at.value
                }
            });
            message.textContent = result.message;
            message.classList.add('is-success');
            form.reset();
            formStartedAt = currentTime();
            startedAt.value = String(formStartedAt);
        } catch (error) {
            message.textContent = error.message;
        } finally {
            submit.disabled = false;
        }
    });

    const adminSessionRequest = request('comments/admin-session')
        .then((result) => {
            if (Number.isFinite(Number(result.serverTime))) {
                serverTimeOffset = Number(result.serverTime) - Date.now();
                formStartedAt += serverTimeOffset;
                startedAt.value = String(formStartedAt);
            }
            if (result.isAdmin && result.csrf) adminCsrf = result.csrf;
        })
        .catch((error) => {
            message.textContent = error.message;
        });
    loadComments();
    adminSessionRequest.then(() => {
        if (adminCsrf) loadComments();
    });
})();
