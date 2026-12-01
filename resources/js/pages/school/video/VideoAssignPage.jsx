import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function VideoAssignPage() {
    return (
        <ErpCrudPage
            title="Assign Video"
            subtitle="Assign recorded video classes to specific classes"
            endpoint="/api/school/lms/video/assign"
            columns={[
                { key: 'video', label: 'VIDEO', render: (r) => <span className="fw-bold">{r.video?.title || `#${r.video_id}`}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => r.school_class?.name || `#${r.class_id}` },
            ]}
            fields={[
                { name: 'video_id', label: 'VIDEO', type: 'select', optionsFrom: 'videos', optionLabel: 'title', required: true },
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes', required: true },
            ]}
        />
    );
}

