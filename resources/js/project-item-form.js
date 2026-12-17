const projectItemForm = document.querySelector('[data-project-item-form]');

if (projectItemForm instanceof HTMLFormElement) {
    const typeSelect = projectItemForm.querySelector('[name="type"]');
    const mediaInput = projectItemForm.querySelector('[name="media_file"]');
    const removeMediaInput = projectItemForm.querySelector('[name="remove_media"]');
    let previousType = typeSelect.value;

    const updateVisibleFields = () => {
        const type = typeSelect.value;
        const isArticle = type === 'article';
        const isLink = type === 'link';
        const mediaRequired = ['audio', 'image', 'document'].includes(type);
        const existingMediaType = mediaInput.dataset.existingMedia;
        const compatibleExistingMedia = (type === 'audio' && existingMediaType === 'audio')
            || (type === 'image' && existingMediaType === 'image')
            || (['article', 'document'].includes(type) && existingMediaType === 'pdf');

        projectItemForm.querySelectorAll('[data-item-field="body"]').forEach((field) => {
            field.hidden = !isArticle;
        });
        projectItemForm.querySelectorAll('[data-item-field="media"]').forEach((field) => {
            field.hidden = isLink;
        });
        projectItemForm.querySelectorAll('[data-item-field="external"]').forEach((field) => {
            field.hidden = !isLink;
        });

        projectItemForm.querySelector('[name="body_sw"]').required = isArticle;
        projectItemForm.querySelector('[name="body_en"]').required = isArticle;
        projectItemForm.querySelector('[name="external_url"]').required = isLink;
        mediaInput.required = mediaRequired && (!compatibleExistingMedia || removeMediaInput?.checked === true);

        mediaInput.accept = {
            audio: '.mp3,.m4a,.wav,audio/mpeg,audio/mp4,audio/wav',
            image: '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp',
            article: '.pdf,application/pdf',
            document: '.pdf,application/pdf',
            link: '',
        }[type] ?? '';
    };

    typeSelect.addEventListener('change', () => {
        if (typeSelect.value !== previousType) {
            mediaInput.value = '';
            previousType = typeSelect.value;
        }

        updateVisibleFields();
    });
    removeMediaInput?.addEventListener('change', updateVisibleFields);
    updateVisibleFields();
}
