import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function VideoPlaylistsPage() {
    return (
        <ErpCrudPage
            title="Video Playlists"
            subtitle="Create structured video playlists for courses"
            endpoint="/api/school/lms/video/playlists"
            columns={[
                { key: 'name', label: 'PLAYLIST NAME', render: (r) => <span className="fw-bold">{r.name || r.title}</span> },
                { key: 'description', label: 'DESCRIPTION' },
            ]}
            fields={[
                { name: 'name', label: 'PLAYLIST NAME', required: true, col: 'col-12' },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
