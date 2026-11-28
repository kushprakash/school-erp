import React, { useEffect, useState } from 'react';
import { ChevronDown, LogOut } from 'lucide-react';

export default function ErpSidebar({
    brandTitle,
    brandSub,
    brandIcon: BrandIcon,
    sections,
    activeKey,
    activeSubKey,
    onSelect,
    onLogout,
    collapsed,
}) {
    const [openDropdown, setOpenDropdown] = useState(activeSubKey ? activeKey : null);

    useEffect(() => {
        if (activeSubKey && activeKey) {
            setOpenDropdown(activeKey);
        }
    }, [activeKey, activeSubKey]);

    const handleTopClick = (item) => {
        if (item.children && item.children.length > 0) {
            setOpenDropdown((prev) => (prev === item.key ? null : item.key));
        } else {
            setOpenDropdown(null);
            onSelect(item.key, null, item);
        }
    };

    const handleSubClick = (parentItem, subItem, e) => {
        e.stopPropagation();
        onSelect(parentItem.key, subItem.key, subItem);
    };

    return (
        <aside className={`sidebar ${collapsed ? 'collapsed' : ''}`}>
            <div className="sidebar-brand-card">
                <div className="sidebar-brand-icon">
                    {BrandIcon ? <BrandIcon size={18} /> : null}
                </div>
                <div className="sidebar-brand-meta">
                    <div className="sidebar-brand-title">{brandTitle}</div>
                    <div className="sidebar-brand-sub">{brandSub}</div>
                </div>
            </div>

            <div className="sidebar-menu">
                {sections.map((section) => (
                    <React.Fragment key={section.label}>
                        <div className="menu-category">{section.label}</div>
                        {section.items.map((item) => {
                            const Icon = item.icon;
                            const hasChildren = Boolean(item.children && item.children.length > 0);
                            const isActive = activeKey === item.key;
                            const isOpen = openDropdown === item.key;

                            return (
                                <React.Fragment key={item.key}>
                                    <div
                                        role="button"
                                        tabIndex={0}
                                        onClick={() => handleTopClick(item)}
                                        onKeyDown={(e) => e.key === 'Enter' && handleTopClick(item)}
                                        className={`menu-item justify-content-between ${isActive ? 'active' : ''}`}
                                    >
                                        <div className="d-flex align-items-center" style={{ minWidth: 0 }}>
                                            {Icon && (
                                                <i className="d-inline-flex align-items-center justify-content-center">
                                                    <Icon size={15} />
                                                </i>
                                            )}
                                            <span>{item.label}</span>
                                        </div>
                                        {hasChildren && !collapsed && (
                                            <ChevronDown
                                                size={12}
                                                className="bi-chevron-down"
                                                style={{
                                                    transform: isOpen ? 'rotate(180deg)' : 'rotate(0deg)',
                                                    transition: 'transform 0.2s ease',
                                                }}
                                            />
                                        )}
                                    </div>

                                    {hasChildren && !collapsed && (
                                        <div
                                            style={{
                                                overflow: 'hidden',
                                                maxHeight: isOpen ? `${item.children.length * 44 + 16}px` : '0px',
                                                transition: 'max-height 0.22s cubic-bezier(0.4, 0, 0.2, 1)',
                                            }}
                                        >
                                            <div className="sidebar-submenu-wrap" style={{ display: 'flex', flexDirection: 'column', gap: '4px', padding: '4px 12px 8px 18px' }}>
                                                {item.children.map((sub) => {
                                                    const isSubActive = activeSubKey === sub.key;
                                                    return (
                                                        <div
                                                            key={sub.key}
                                                            role="button"
                                                            tabIndex={0}
                                                            onClick={(e) => handleSubClick(item, sub, e)}
                                                            onKeyDown={(e) => e.key === 'Enter' && handleSubClick(item, sub, e)}
                                                            className={`menu-item ${isSubActive ? 'active' : ''}`}
                                                            style={{
                                                                padding: '0 14px 0 24px',
                                                                fontSize: '12.5px',
                                                                minHeight: '36px',
                                                                height: '36px',
                                                                margin: 0,
                                                                borderRadius: '10px',
                                                                color: isSubActive ? '#0ea5e9' : '#94a3b8',
                                                                background: isSubActive ? 'rgba(255, 255, 255, 0.08)' : 'transparent',
                                                                fontWeight: isSubActive ? 600 : 500,
                                                                position: 'relative',
                                                            }}
                                                        >
                                                            {isSubActive && (
                                                                <span
                                                                    style={{
                                                                        position: 'absolute',
                                                                        left: '10px',
                                                                        top: '50%',
                                                                        transform: 'translateY(-50%)',
                                                                        width: '3px',
                                                                        height: '18px',
                                                                        backgroundColor: '#ffffff',
                                                                        borderRadius: '99px',
                                                                    }}
                                                                />
                                                            )}
                                                            <span>{sub.label}</span>
                                                        </div>
                                                    );
                                                })}
                                            </div>
                                        </div>
                                    )}
                                </React.Fragment>
                            );
                        })}
                    </React.Fragment>
                ))}
            </div>

            {onLogout && (
                <div className="p-3 border-top" style={{ borderColor: 'rgba(255,255,255,0.08)' }}>
                    <button
                        type="button"
                        onClick={onLogout}
                        className="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2 text-light"
                        style={{ background: 'rgba(255,255,255,0.08)', border: '1px solid rgba(255,255,255,0.12)' }}
                    >
                        <LogOut size={14} />
                        {!collapsed && <span>Logout</span>}
                    </button>
                </div>
            )}
        </aside>
    );
}

