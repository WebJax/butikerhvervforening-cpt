import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';

// Import the profile card block
import './profile-card.js';

registerBlockType('butikerhvervforening-cpt/interaktivt-kort', {
    title: __('Interaktivt Kort', 'butikerhvervforening-cpt'),
    icon: 'location-alt',
    category: 'widgets',
    edit: () => {
        return (
            <div>
                <p>{__('Interaktivt Kort - Vises på forsiden.', 'butikerhvervforening-cpt')}</p>
            </div>
        );
    },
    save: () => {
        return null; // Rendered server-side.
    },
});
