import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function VideoLibraryPage() {
    return (
        <ErpCrudPage
            title="Video Library"
            subtitle="Manage recorded video lessons and streaming URLs"
            endpoint="/api/school/lms/video/library"
            columns={[
                { key: 'title', label: 'VIDEO TITLE', render: (r) => <span className="fw-bold">{r.title}</span> },
                { key: 'category', label: 'CATEGORY', render: (r) => r.category?.name || '—' },
                { key: 'subject', label: 'SUBJECT', render: (r) => r.subject?.name || '—' },
                { key: 'video_url', label: 'VIDEO URL', render: (r) => r.video_url ? <a href={r.video_url} target="_blank" rel="noreferrer">Open Video</a> : '—' },
            ]}
            fields={[
                { name: 'title', label: 'VIDEO TITLE', required: true, col: 'col-12' },
                { name: 'category_id', label: 'CATEGORY', type: 'select', optionsFrom: 'categories' },
                { name: 'subject_id', label: 'SUBJECT', type: 'select', optionsFrom: 'subjects' },
                { name: 'video_url', label: 'VIDEO URL', required: true, col: 'col-12' },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
