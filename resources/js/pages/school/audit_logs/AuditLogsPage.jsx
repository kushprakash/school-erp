import React from 'react';
import ModuleWorkspace from '../../../components/ModuleWorkspace';

export default function AuditLogsPage() {
    return <ModuleWorkspace moduleSlug="audit-logs" title="System Audit Logs" readOnly={true} />;
}
