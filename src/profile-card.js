import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { 
    PanelBody, 
    TextControl, 
    ToggleControl, 
    SelectControl,
    Spinner,
    Button
} from '@wordpress/components';
import { 
    InspectorControls,
    BlockControls 
} from '@wordpress/block-editor';
import { useState, useEffect } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

const ProfileCardEdit = ({ attributes, setAttributes }) => {
    const {
        postId,
        postType,
        showLogo,
        showFeaturedImage,
        showContact,
        showSocial,
        cardStyle
    } = attributes;

    const [posts, setPosts] = useState([]);
    const [loading, setLoading] = useState(false);
    const [searchTerm, setSearchTerm] = useState('');
    const [selectedPost, setSelectedPost] = useState(null);

    // Fetch posts based on post type
    const fetchPosts = async (type = 'butiksside', search = '') => {
        setLoading(true);
        try {
            let url = `/wp/v2/${type}?per_page=20&_embed=1`;
            if (search) {
                url += `&search=${encodeURIComponent(search)}`;
            }
            
            const fetchedPosts = await apiFetch({ path: url });
            setPosts(fetchedPosts);
        } catch (error) {
            console.error('Error fetching posts:', error);
            setPosts([]);
        }
        setLoading(false);
    };

    // Load posts when component mounts or post type changes
    useEffect(() => {
        fetchPosts(postType, searchTerm);
    }, [postType]);

    // Search with debounce
    useEffect(() => {
        const timeoutId = setTimeout(() => {
            if (searchTerm) {
                fetchPosts(postType, searchTerm);
            } else {
                fetchPosts(postType);
            }
        }, 300);

        return () => clearTimeout(timeoutId);
    }, [searchTerm, postType]);

    // Get selected post data
    useEffect(() => {
        if (postId) {
            const post = posts.find(p => p.id.toString() === postId.toString());
            setSelectedPost(post);
        }
    }, [postId, posts]);

    const handlePostSelect = (selectedPostId) => {
        setAttributes({ postId: selectedPostId });
    };

    const renderPreview = () => {
        if (!selectedPost) {
            return (
                <div className="bef-profile-card-placeholder">
                    <p>{__('Vælg et indlæg fra sidepanelet for at vise profil-kortet', 'butikerhvervforening-cpt')}</p>
                </div>
            );
        }

        const logoUrl = selectedPost.logo_url || '';
        const featuredImage = selectedPost._embedded?.['wp:featuredmedia']?.[0]?.source_url;
        
        return (
            <div className={`bef-profile-card bef-profile-card--${cardStyle}`}>
                {showFeaturedImage && featuredImage && (
                    <div className="bef-profile-card__featured-image">
                        <img src={featuredImage} alt={selectedPost.title.rendered} />
                    </div>
                )}
                
                <div className="bef-profile-card__header">
                    <div className="bef-profile-card__title-container">
                        {showLogo && logoUrl && (
                            <div className="bef-profile-card__logo">
                                <img src={logoUrl} alt={`${selectedPost.title.rendered} logo`} />
                            </div>
                        )}
                        <h3 className="bef-profile-card__title">{selectedPost.title.rendered}</h3>
                    </div>
                </div>

                {showContact && (
                    <div className="bef-profile-card__contact">
                        {selectedPost.address && (
                            <div className="bef-profile-card__address">
                                <strong>{__('Adresse:', 'butikerhvervforening-cpt')}</strong><br />
                                {selectedPost.address}<br />
                                {selectedPost.postal} {selectedPost.city}
                            </div>
                        )}
                        {selectedPost.phone && (
                            <div className="bef-profile-card__phone">
                                <strong>{__('Telefon:', 'butikerhvervforening-cpt')}</strong> {selectedPost.phone}
                            </div>
                        )}
                        {selectedPost.email && (
                            <div className="bef-profile-card__email">
                                <strong>{__('Email:', 'butikerhvervforening-cpt')}</strong> {selectedPost.email}
                            </div>
                        )}
                    </div>
                )}

                {showSocial && (
                    <div className="bef-profile-card__social">
                        {selectedPost.website && (
                            <a href={selectedPost.website} target="_blank" rel="noopener noreferrer" 
                               className="bef-social-link bef-social-link--website"
                               title={__('Hjemmeside', 'butikerhvervforening-cpt')}>
                                <svg className="bef-social-icon" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                                </svg>
                                <span>{__('Hjemmeside', 'butikerhvervforening-cpt')}</span>
                            </a>
                        )}
                        {selectedPost.facebook && (
                            <a href={selectedPost.facebook} target="_blank" rel="noopener noreferrer" 
                               className="bef-social-link bef-social-link--facebook"
                               title={__('Facebook', 'butikerhvervforening-cpt')}>
                                <svg className="bef-social-icon" viewBox="0 0 26 26" fill="currentColor">
                                    <path d="M23.214,2.25H2.786A2.786,2.786,0,0,0,0,5.036V25.464A2.786,2.786,0,0,0,2.786,28.25h7.965V19.411H7.095V15.25h3.656V12.079c0-3.607,2.147-5.6,5.436-5.6a22.15,22.15,0,0,1,3.222.281V10.3H17.595a2.08,2.08,0,0,0-2.346,2.248v2.7h3.992L18.6,19.411H15.249V28.25h7.965A2.786,2.786,0,0,0,26,25.464V5.036A2.786,2.786,0,0,0,23.214,2.25Z" transform="translate(0 -2.25)"/>
                                </svg>
                                <span>{__('Facebook', 'butikerhvervforening-cpt')}</span>
                            </a>
                        )}
                        {selectedPost.instagram && (
                            <a href={selectedPost.instagram} target="_blank" rel="noopener noreferrer" 
                               className="bef-social-link bef-social-link--instagram"
                               title={__('Instagram', 'butikerhvervforening-cpt')}>
                                <svg className="bef-social-icon" viewBox="0 0 26 26" fill="currentColor">
                                    <path d="M13,8.572a6.666,6.666,0,1,0,6.665,6.666A6.655,6.655,0,0,0,13,8.572Zm0,11a4.334,4.334,0,1,1,4.333-4.334A4.341,4.341,0,0,1,13,19.572ZM21.489,8.3a1.554,1.554,0,1,1-1.554-1.555A1.551,1.551,0,0,1,21.489,8.3ZM25.9,9.877a7.7,7.7,0,0,0-2.1-5.448,7.742,7.742,0,0,0-5.447-2.1c-2.146-.122-8.579-.122-10.725,0A7.731,7.731,0,0,0,2.186,4.423a7.721,7.721,0,0,0-2.1,5.448c-.122,2.147-.122,8.581,0,10.727a7.7,7.7,0,0,0,2.1,5.448,7.752,7.752,0,0,0,5.447,2.1c2.146.122,8.579.122,10.725,0a7.692,7.692,0,0,0,5.447-2.1A7.746,7.746,0,0,0,25.9,20.6c.122-2.147.122-8.575,0-10.721ZM23.131,22.9a4.387,4.387,0,0,1-2.471,2.471c-1.711.679-5.771.522-7.662.522s-5.957.151-7.662-.522A4.387,4.387,0,0,1,2.864,22.9c-.679-1.711-.522-5.773-.522-7.664s-.151-5.958.522-7.664A4.387,4.387,0,0,1,5.335,5.1C7.046,4.423,11.107,4.58,13,4.58s5.957-.151,7.662.522a4.387,4.387,0,0,1,2.471,2.471c.679,1.711.522,5.773.522,7.664S23.809,21.2,23.131,22.9Z" transform="translate(0.005 -2.238)"/>
                                </svg>
                                <span>{__('Instagram', 'butikerhvervforening-cpt')}</span>
                            </a>
                        )}
                    </div>
                )}

            </div>
        );
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Indlæg Indstillinger', 'butikerhvervforening-cpt')} initialOpen={true}>
                    <SelectControl
                        label={__('Post Type', 'butikerhvervforening-cpt')}
                        value={postType}
                        options={[
                            { label: __('Butikker', 'butikerhvervforening-cpt'), value: 'butiksside' },
                            { label: __('Erhverv', 'butikerhvervforening-cpt'), value: 'erhvervsside' },
                            { label: __('Foreninger', 'butikerhvervforening-cpt'), value: 'foreningsside' }
                        ]}
                        onChange={(value) => {
                            setAttributes({ postType: value, postId: '' });
                            setSelectedPost(null);
                        }}
                    />

                    <TextControl
                        label={__('Søg efter indlæg', 'butikerhvervforening-cpt')}
                        value={searchTerm}
                        onChange={setSearchTerm}
                        placeholder={__('Indtast søgeord...', 'butikerhvervforening-cpt')}
                    />

                    {loading && <Spinner />}

                    {posts.length > 0 ? (
                        <div className="bef-post-selector">
                            <label>{__('Vælg indlæg:', 'butikerhvervforening-cpt')}</label>
                            {posts.map(post => (
                                <Button
                                    key={post.id}
                                    className={`bef-post-option ${postId == post.id ? 'is-selected' : ''}`}
                                    onClick={() => handlePostSelect(post.id.toString())}
                                    variant={postId == post.id ? 'primary' : 'secondary'}
                                >
                                    {post.title.rendered}
                                </Button>
                            ))}
                        </div>
                    ) : !loading && (
                        <div className="bef-no-posts">
                            <p>{__('Ingen indlæg fundet.', 'butikerhvervforening-cpt')}</p>
                            {searchTerm && (
                                <p><small>{__('Prøv et andet søgeord eller tjek om der er oprettet indlæg af denne type.', 'butikerhvervforening-cpt')}</small></p>
                            )}
                        </div>
                    )}
                </PanelBody>

                <PanelBody title={__('Visningsindstillinger', 'butikerhvervforening-cpt')} initialOpen={false}>
                    <SelectControl
                        label={__('Kort stil', 'butikerhvervforening-cpt')}
                        value={cardStyle}
                        options={[
                            { label: __('Standard', 'butikerhvervforening-cpt'), value: 'standard' },
                            { label: __('Kompakt', 'butikerhvervforening-cpt'), value: 'compact' },
                            { label: __('Uddybet', 'butikerhvervforening-cpt'), value: 'detailed' }
                        ]}
                        onChange={(value) => setAttributes({ cardStyle: value })}
                    />

                    <ToggleControl
                        label={__('Vis logo', 'butikerhvervforening-cpt')}
                        checked={showLogo}
                        onChange={(value) => setAttributes({ showLogo: value })}
                    />

                    <ToggleControl
                        label={__('Vis udvalgt billede', 'butikerhvervforening-cpt')}
                        checked={showFeaturedImage}
                        onChange={(value) => setAttributes({ showFeaturedImage: value })}
                    />

                    <ToggleControl
                        label={__('Vis kontaktoplysninger', 'butikerhvervforening-cpt')}
                        checked={showContact}
                        onChange={(value) => setAttributes({ showContact: value })}
                    />

                    <ToggleControl
                        label={__('Vis sociale links', 'butikerhvervforening-cpt')}
                        checked={showSocial}
                        onChange={(value) => setAttributes({ showSocial: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <div className="bef-profile-card-editor">
                {renderPreview()}
            </div>
        </>
    );
};

registerBlockType('butikerhvervforening-cpt/profile-card', {
    title: __('Profil Kort', 'butikerhvervforening-cpt'),
    description: __('Vis en profil-kort med kontaktoplysninger og sociale links', 'butikerhvervforening-cpt'),
    icon: 'id-alt',
    category: 'widgets',
    keywords: [
        __('profil', 'butikerhvervforening-cpt'),
        __('kontakt', 'butikerhvervforening-cpt'),
        __('kort', 'butikerhvervforening-cpt'),
        __('butik', 'butikerhvervforening-cpt'),
        __('erhverv', 'butikerhvervforening-cpt'),
        __('forening', 'butikerhvervforening-cpt')
    ],
    attributes: {
        postId: {
            type: 'string',
            default: ''
        },
        postType: {
            type: 'string',
            default: 'butiksside'
        },
        showLogo: {
            type: 'boolean',
            default: true
        },
        showFeaturedImage: {
            type: 'boolean',
            default: true
        },
        showContact: {
            type: 'boolean',
            default: true
        },
        showSocial: {
            type: 'boolean',
            default: true
        },
        cardStyle: {
            type: 'string',
            default: 'standard'
        }
    },
    edit: ProfileCardEdit,
    save: () => null // Server-side rendering
});
