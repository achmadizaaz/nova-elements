<?php

namespace NovaElements\Core;

use NovaElements\Widgets\Heading\AdvancedHeadingWidget;
use NovaElements\Widgets\Typography\AnimatedHeadingWidget;
use NovaElements\Widgets\Typography\GradientHeadingWidget;
use NovaElements\Widgets\Typography\DualColorHeadingWidget;
use NovaElements\Widgets\Typography\TextHighlightWidget;
use NovaElements\Widgets\Typography\TextMarqueeWidget;
use NovaElements\Widgets\Typography\AdvancedTextBlockWidget;
use NovaElements\Widgets\Typography\DropCapWidget;
use NovaElements\Widgets\Typography\BlockquoteWidget;
use NovaElements\Widgets\Typography\IconListWidget;
use NovaElements\Widgets\Blog\BlogGridWidget;
use NovaElements\Widgets\Blog\BlogListWidget;
use NovaElements\Widgets\Blog\BlogMasonryWidget;
use NovaElements\Widgets\Blog\BlogCarouselWidget;
use NovaElements\Widgets\Blog\FeaturedPostsWidget;
use NovaElements\Widgets\Blog\MagazineLayoutWidget;
use NovaElements\Widgets\Blog\PostTimelineWidget;
use NovaElements\Widgets\Blog\RelatedPostsWidget;
use NovaElements\Widgets\Blog\PostCategoriesWidget;
use NovaElements\Widgets\Blog\AuthorProfileWidget;
use NovaElements\Widgets\Blog\AdvancedPostMetaWidget;
use NovaElements\Widgets\Cards\FeatureCardWidget;
use NovaElements\Widgets\Media\ImageGalleryWidget;
use NovaElements\Widgets\Media\ImageCarouselWidget;
use NovaElements\Widgets\Media\VideoGalleryWidget;
use NovaElements\Widgets\Media\VideoPopupWidget;
use NovaElements\Widgets\Media\BeforeAfterSliderWidget;
use NovaElements\Widgets\Media\ImageHoverEffectsWidget;
use NovaElements\Widgets\Media\LogoCarouselWidget;
use NovaElements\Widgets\Media\FilterableGalleryWidget;
use NovaElements\Widgets\Media\ImageAccordionWidget;
use NovaElements\Widgets\Media\MediaShowcaseWidget;
use NovaElements\Widgets\Cards\FeatureShowcaseWidget;
use NovaElements\Widgets\Interactive\AdvancedAccordionWidget;
use NovaElements\Widgets\Interactive\AdvancedTabsWidget;
use NovaElements\Widgets\Interactive\ModalPopupWidget;
use NovaElements\Widgets\Interactive\AdvancedFaqWidget;
use NovaElements\Widgets\Interactive\ImageComparisonWidget;
use NovaElements\Widgets\Interactive\OffCanvasContentWidget;
use NovaElements\Widgets\Interactive\AdvancedButtonGroupWidget;
use NovaElements\Widgets\Interactive\TooltipWidget;
use NovaElements\Widgets\Interactive\ContentToggleWidget;
use NovaElements\Widgets\Interactive\InteractiveHotspotWidget;
use NovaElements\Widgets\Cards\InfoCardWidget;
use NovaElements\Widgets\Cards\ServiceCardWidget;
use NovaElements\Widgets\Cards\ProfileCardWidget;
use NovaElements\Widgets\Cards\ImageBoxWidget;
use NovaElements\Widgets\Cards\PricingCardWidget;
use NovaElements\Widgets\Cards\TeamMemberCardWidget;
use NovaElements\Widgets\Cards\IconBoxWidget;
use NovaElements\Widgets\Cards\FlipCardWidget;
use NovaElements\Widgets\Cards\HoverCardWidget;
use NovaElements\Widgets\Buttons\AdvancedButtonWidget;
use NovaElements\Widgets\Testimonials\TestimonialsWidget;
use NovaElements\Widgets\Team\TeamWidget;
use NovaElements\Widgets\Institutional\AnnouncementBoxWidget;
use NovaElements\Widgets\Institutional\DocumentCardWidget;
use NovaElements\Widgets\Institutional\AchievementShowcaseWidget;
use NovaElements\Widgets\Institutional\AcademicProgramCardWidget;
use NovaElements\Widgets\Navigation\BreadcrumbsWidget;
use NovaElements\Widgets\Navigation\ContentTimelineWidget;
use NovaElements\Widgets\Navigation\VerticalTimelineWidget;
use NovaElements\Widgets\Navigation\StepsWidget;
use NovaElements\Widgets\Navigation\NavigationMenuWidget;
use NovaElements\Widgets\Navigation\SearchBoxWidget;
use NovaElements\Widgets\Navigation\TableOfContentsWidget;
use NovaElements\Widgets\Navigation\ContentSliderWidget;
use NovaElements\Widgets\Marketing\HeroBannerWidget;
use NovaElements\Widgets\Marketing\CallToActionWidget;
use NovaElements\Widgets\Marketing\PricingTableWidget;
use NovaElements\Widgets\Marketing\PricingComparisonWidget;
use NovaElements\Widgets\Marketing\CountdownTimerWidget;
use NovaElements\Widgets\Marketing\ProgressBarWidget;
use NovaElements\Widgets\Marketing\CircularProgressWidget;
use NovaElements\Widgets\Marketing\CounterWidget;
use NovaElements\Widgets\Marketing\SkillBarWidget;
use NovaElements\Widgets\Marketing\StatisticsGridWidget;
use NovaElements\Widgets\Marketing\ClientLogoGridWidget;

defined( 'ABSPATH' ) || exit;

final class WidgetRegistry {
	public function all(): array {
		return array(
			'ne-advanced-heading' => array(
				'class'       => AdvancedHeadingWidget::class,
				'title'       => __( 'Advanced Heading', 'nova-elements' ),
				'description' => __( 'Compose a semantic heading and optional subtitle with responsive typography and five layouts.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-heading' ) ),
				'style'       => 'heading',
				'woocommerce' => false,
			),
			'ne-animated-heading' => array(
				'class'       => AnimatedHeadingWidget::class,
				'title'       => __( 'Animated Heading', 'nova-elements' ),
				'description' => __( 'Rotate a set of words inside a heading, with one sentence for screen readers and an optional pause button.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-animated-heading' ) ),
				'style'       => 'typography',
				'script'      => 'typography',
				'woocommerce' => false,
			),
			'ne-gradient-heading' => array(
				'class'       => GradientHeadingWidget::class,
				'title'       => __( 'Gradient Heading', 'nova-elements' ),
				'description' => __( 'Paint a heading with a two- or three-stop gradient and an optional slow color shift.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-gradient-heading' ) ),
				'style'       => 'typography',
				'woocommerce' => false,
			),
			'ne-dual-color-heading' => array(
				'class'       => DualColorHeadingWidget::class,
				'title'       => __( 'Dual Color Heading', 'nova-elements' ),
				'description' => __( 'Split a heading into plain and accented parts with color, underline, band or outline treatments.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-dual-color-heading' ) ),
				'style'       => 'typography',
				'woocommerce' => false,
			),
			'ne-text-highlight' => array(
				'class'       => TextHighlightWidget::class,
				'title'       => __( 'Text Highlight', 'nova-elements' ),
				'description' => __( 'Emphasize part of a heading with a hand-drawn underline, circle, strike or highlighter mark.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-text-highlight' ) ),
				'style'       => 'typography',
				'script'      => 'typography',
				'woocommerce' => false,
			),
			'ne-text-marquee' => array(
				'class'       => TextMarqueeWidget::class,
				'title'       => __( 'Text Marquee', 'nova-elements' ),
				'description' => __( 'Scroll a band of short phrases in a seamless loop with a pause button and a static fallback.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-text-marquee' ) ),
				'style'       => 'typography',
				'script'      => 'typography',
				'woocommerce' => false,
			),
			'ne-advanced-text-block' => array(
				'class'       => AdvancedTextBlockWidget::class,
				'title'       => __( 'Advanced Text Block', 'nova-elements' ),
				'description' => __( 'Set rich text with a lead paragraph, responsive columns and a readable line length.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-text-block' ) ),
				'style'       => 'typography',
				'woocommerce' => false,
			),
			'ne-drop-cap' => array(
				'class'       => DropCapWidget::class,
				'title'       => __( 'Drop Cap', 'nova-elements' ),
				'description' => __( 'Open rich text with a decorated initial letter sized in lines.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-drop-cap' ) ),
				'style'       => 'typography',
				'woocommerce' => false,
			),
			'ne-blockquote' => array(
				'class'       => BlockquoteWidget::class,
				'title'       => __( 'Blockquote', 'nova-elements' ),
				'description' => __( 'Present a quotation with a linked source, author, role and optional photo.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-blockquote' ) ),
				'style'       => 'typography',
				'woocommerce' => false,
			),
			'ne-icon-list' => array(
				'class'       => IconListWidget::class,
				'title'       => __( 'Icon List', 'nova-elements' ),
				'description' => __( 'List items with icons, descriptions and optional links in stacked columns or one inline row.', 'nova-elements' ),
				'category'    => 'typography',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-icon-list' ) ),
				'style'       => 'typography',
				'woocommerce' => false,
			),
			'ne-blog-grid' => array(
				'class'       => BlogGridWidget::class,
				'title'       => __( 'Blog Grid', 'nova-elements' ),
				'description' => __( 'Display published posts with taxonomy filters, metadata and independent pagination.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-blog-grid' ) ),
				'style'       => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-blog-list' => array(
				'class'       => BlogListWidget::class,
				'title'       => __( 'Blog List', 'nova-elements' ),
				'description' => __( 'Display a sequential reading list with responsive media and text placement.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-blog-list' ) ),
				'style'       => 'blog-collection',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-blog-masonry' => array(
				'class'       => BlogMasonryWidget::class,
				'title'       => __( 'Blog Masonry', 'nova-elements' ),
				'description' => __( 'Arrange variable-height posts in responsive masonry columns.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-blog-masonry' ) ),
				'style'       => 'blog-collection',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-blog-carousel' => array(
				'class'       => BlogCarouselWidget::class,
				'title'       => __( 'Blog Carousel', 'nova-elements' ),
				'description' => __( 'Browse posts in a scrollable carousel with responsive slides and optional autoplay.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-blog-carousel' ) ),
				'style'       => 'blog-collection',
				'base_style'  => 'blog-grid',
				'script'      => 'blog-carousel',
				'woocommerce' => false,
			),
			'ne-featured-posts' => array(
				'class'       => FeaturedPostsWidget::class,
				'title'       => __( 'Featured Posts', 'nova-elements' ),
				'description' => __( 'Show a lead article with supporting stories from a curated or sticky-post query.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-featured-posts' ) ),
				'style'       => 'blog-editorial',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-magazine-layout' => array(
				'class'       => MagazineLayoutWidget::class,
				'title'       => __( 'Magazine Layout', 'nova-elements' ),
				'description' => __( 'Pair a lead article with a responsive group of supporting stories.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-magazine-layout' ) ),
				'style'       => 'blog-editorial',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-post-timeline' => array(
				'class'       => PostTimelineWidget::class,
				'title'       => __( 'Post Timeline', 'nova-elements' ),
				'description' => __( 'Browse public posts in an ordered timeline by publication date.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-post-timeline' ) ),
				'style'       => 'blog-editorial',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-related-posts' => array(
				'class'       => RelatedPostsWidget::class,
				'title'       => __( 'Related Posts', 'nova-elements' ),
				'description' => __( 'Display related articles based on terms shared with a public reference post.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-related-posts' ) ),
				'style'       => 'blog-context',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-post-categories' => array(
				'class'       => PostCategoriesWidget::class,
				'title'       => __( 'Post Categories', 'nova-elements' ),
				'description' => __( 'Display linked categories or public taxonomy terms with optional counts and descriptions.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-post-categories' ) ),
				'style'       => 'blog-context',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-author-profile' => array(
				'class'       => AuthorProfileWidget::class,
				'title'       => __( 'Author Profile', 'nova-elements' ),
				'description' => __( 'Display the public profile of an article author or selected contributor.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-author-profile' ) ),
				'style'       => 'blog-context',
				'base_style'  => 'blog-grid',
				'woocommerce' => false,
			),
			'ne-advanced-post-meta' => array(
				'class'       => AdvancedPostMetaWidget::class,
				'title'       => __( 'Advanced Post Meta', 'nova-elements' ),
				'description' => __( 'Show a configurable byline, dates, categories, reading time and public metadata for an article.', 'nova-elements' ),
				'category'    => 'posts',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-post-meta' ) ),
				'style'       => 'post-meta',
				'woocommerce' => false,
			),
			'ne-feature-card' => array(
				'class'       => FeatureCardWidget::class,
				'title'       => __( 'Feature Card', 'nova-elements' ),
				'description' => __( 'Present a feature with an image or icon, descriptive copy and a link.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-feature-card' ) ),
				'style'       => 'feature-card',
				'woocommerce' => false,
			),
			'ne-info-card' => array(
				'class'       => InfoCardWidget::class,
				'title'       => __( 'Info Card', 'nova-elements' ),
				'description' => __( 'Present key information with an optional note and link.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-info-card' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-service-card' => array(
				'class'       => ServiceCardWidget::class,
				'title'       => __( 'Service Card', 'nova-elements' ),
				'description' => __( 'Describe a service with an image or icon, benefits and a clear action.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-service-card' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-profile-card' => array(
				'class'       => ProfileCardWidget::class,
				'title'       => __( 'Profile Card', 'nova-elements' ),
				'description' => __( 'Introduce a person with a portrait, role and biography using manual or public post content.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-profile-card' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-team-member-card' => array(
				'class'       => TeamMemberCardWidget::class,
				'title'       => __( 'Team Member Card', 'nova-elements' ),
				'description' => __( 'Introduce a team member with a portrait, role, department and contact link.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-team-member-card' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-team' => array(
				'class'       => TeamWidget::class,
				'title'       => __( 'Team', 'nova-elements' ),
				'description' => __( 'Show team or board members with a role badge on each image and a role filter.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-team' ) ),
				'style'       => 'team',
				'script'      => 'team',
				'woocommerce' => false,
			),
			'ne-pricing-card' => array(
				'class'       => PricingCardWidget::class,
				'title'       => __( 'Pricing Card', 'nova-elements' ),
				'description' => __( 'Show a plan, a current or previous price, and included features.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-pricing-card' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-image-box' => array(
				'class'       => ImageBoxWidget::class,
				'title'       => __( 'Image Box', 'nova-elements' ),
				'description' => __( 'Pair a responsive image and optional caption with a heading and a link.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-image-box' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-icon-box' => array(
				'class'       => IconBoxWidget::class,
				'title'       => __( 'Icon Box', 'nova-elements' ),
				'description' => __( 'Present an icon or image with a heading, description and action.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-icon-box' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-flip-card' => array(
				'class'       => FlipCardWidget::class,
				'title'       => __( 'Flip Card', 'nova-elements' ),
				'description' => __( 'Reveal a second face with a native keyboard and touch disclosure.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-flip-card' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-hover-card' => array(
				'class'       => HoverCardWidget::class,
				'title'       => __( 'Hover Card', 'nova-elements' ),
				'description' => __( 'Highlight an image or icon on hover and keyboard focus with the content always visible.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-hover-card' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-feature-showcase' => array(
				'class'       => FeatureShowcaseWidget::class,
				'title'       => __( 'Feature Showcase', 'nova-elements' ),
				'description' => __( 'Present a lead feature with media, an action, and an ordered collection of supporting benefits.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-feature-showcase' ) ),
				'style'       => 'content-cards',
				'base_style'  => 'feature-card',
				'woocommerce' => false,
			),
			'ne-advanced-accordion' => array(
				'class'       => AdvancedAccordionWidget::class,
				'title'       => __( 'Advanced Accordion', 'nova-elements' ),
				'description' => __( 'Organize rich content into keyboard-friendly disclosure panels.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-accordion' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-advanced-tabs' => array(
				'class'       => AdvancedTabsWidget::class,
				'title'       => __( 'Advanced Tabs', 'nova-elements' ),
				'description' => __( 'Present related content in tabs with responsive keyboard navigation.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-tabs' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-modal-popup' => array(
				'class'       => ModalPopupWidget::class,
				'title'       => __( 'Modal Popup', 'nova-elements' ),
				'description' => __( 'Open an accessible dialog with a heading, description and optional action.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-modal-popup' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-tooltip' => array(
				'class'       => TooltipWidget::class,
				'title'       => __( 'Tooltip', 'nova-elements' ),
				'description' => __( 'Show a short explanation on hover, focus, or tap.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-tooltip' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-content-toggle' => array(
				'class'       => ContentToggleWidget::class,
				'title'       => __( 'Content Toggle', 'nova-elements' ),
				'description' => __( 'Switch between two labeled versions of rich content.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-content-toggle' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-interactive-hotspot' => array(
				'class'       => InteractiveHotspotWidget::class,
				'title'       => __( 'Interactive Hotspot', 'nova-elements' ),
				'description' => __( 'Add interactive numbered markers and explanations to an image.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-interactive-hotspot' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-image-comparison' => array(
				'class'       => ImageComparisonWidget::class,
				'title'       => __( 'Image Comparison', 'nova-elements' ),
				'description' => __( 'Compare two images with a native accessible range input.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-image-comparison' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-off-canvas-content' => array(
				'class'       => OffCanvasContentWidget::class,
				'title'       => __( 'Off-Canvas Content', 'nova-elements' ),
				'description' => __( 'Open a keyboard-accessible content drawer from either edge.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-off-canvas-content' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-advanced-button-group' => array(
				'class'       => AdvancedButtonGroupWidget::class,
				'title'       => __( 'Advanced Button Group', 'nova-elements' ),
				'description' => __( 'Present a responsive group of independent action links.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-button-group' ) ),
				'style'       => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-advanced-faq' => array(
				'class'       => AdvancedFaqWidget::class,
				'title'       => __( 'Advanced FAQ', 'nova-elements' ),
				'description' => __( 'Present reorderable questions and rich-text answers as accessible disclosures.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-faq' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-image-gallery' => array(
				'class'       => ImageGalleryWidget::class,
				'title'       => __( 'Image Gallery', 'nova-elements' ),
				'description' => __( 'Image Gallery with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-image-gallery' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-image-carousel' => array(
				'class'       => ImageCarouselWidget::class,
				'title'       => __( 'Image Carousel', 'nova-elements' ),
				'description' => __( 'Image Carousel with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-image-carousel' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-video-gallery' => array(
				'class'       => VideoGalleryWidget::class,
				'title'       => __( 'Video Gallery', 'nova-elements' ),
				'description' => __( 'Video Gallery with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-video-gallery' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-video-popup' => array(
				'class'       => VideoPopupWidget::class,
				'title'       => __( 'Video Popup', 'nova-elements' ),
				'description' => __( 'Video Popup with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-video-popup' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-before-after-slider' => array(
				'class'       => BeforeAfterSliderWidget::class,
				'title'       => __( 'Before/After Slider', 'nova-elements' ),
				'description' => __( 'Before/After Slider with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-before-after-slider' ) ),
				'style'       => 'interactive-panels',
				'script'      => 'interactive-panels',
				'woocommerce' => false,
			),
			'ne-image-hover-effects' => array(
				'class'       => ImageHoverEffectsWidget::class,
				'title'       => __( 'Image Hover Effects', 'nova-elements' ),
				'description' => __( 'Image Hover Effects with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-image-hover-effects' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-logo-carousel' => array(
				'class'       => LogoCarouselWidget::class,
				'title'       => __( 'Logo Carousel', 'nova-elements' ),
				'description' => __( 'Logo Carousel with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-logo-carousel' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-filterable-gallery' => array(
				'class'       => FilterableGalleryWidget::class,
				'title'       => __( 'Filterable Gallery', 'nova-elements' ),
				'description' => __( 'Filterable Gallery with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-filterable-gallery' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-image-accordion' => array(
				'class'       => ImageAccordionWidget::class,
				'title'       => __( 'Image Accordion', 'nova-elements' ),
				'description' => __( 'Image Accordion with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-image-accordion' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-media-showcase' => array(
				'class'       => MediaShowcaseWidget::class,
				'title'       => __( 'Media Showcase', 'nova-elements' ),
				'description' => __( 'Media Showcase with responsive media and five visual presets.', 'nova-elements' ),
				'category'    => 'media',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-media-showcase' ) ),
				'style'       => 'media-gallery',
				'script'      => 'media-gallery',
				'woocommerce' => false,
			),
			'ne-advanced-button' => array(
				'class'       => AdvancedButtonWidget::class,
				'title'       => __( 'Advanced Button', 'nova-elements' ),
				'description' => __( 'Create a responsive link with icon placement and independently styled interaction states.', 'nova-elements' ),
				'category'    => 'interactive',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-advanced-button' ) ),
				'style'       => 'advanced-button',
				'woocommerce' => false,
			),
			'ne-testimonials' => array(
				'class'       => TestimonialsWidget::class,
				'title'       => __( 'Testimonials', 'nova-elements' ),
				'description' => __( 'Display repeatable quotes and ratings in a grid or accessible scrolling carousel.', 'nova-elements' ),
				'category'    => 'cards',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-testimonials' ) ),
				'style'       => 'testimonials',
				'woocommerce' => false,
			),
			'ne-announcement-box' => array(
				'class'       => AnnouncementBoxWidget::class,
				'title'       => __( 'Announcement Box', 'nova-elements' ),
				'description' => __( 'Post a dated notice marked as information, important, urgent or good news, with an optional end date.', 'nova-elements' ),
				'category'    => 'institutional',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-announcement-box' ) ),
				'style'       => 'institutional',
				'woocommerce' => false,
			),
			'ne-document-card' => array(
				'class'       => DocumentCardWidget::class,
				'title'       => __( 'Document Card', 'nova-elements' ),
				'description' => __( 'Offer a downloadable file with its type and size read from the Media Library.', 'nova-elements' ),
				'category'    => 'institutional',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-document-card' ) ),
				'style'       => 'institutional',
				'woocommerce' => false,
			),
			'ne-achievement-showcase' => array(
				'class'       => AchievementShowcaseWidget::class,
				'title'       => __( 'Achievement Showcase', 'nova-elements' ),
				'description' => __( 'Show accreditations, rankings and awards with grades, issuers and years.', 'nova-elements' ),
				'category'    => 'institutional',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-achievement-showcase' ) ),
				'style'       => 'institutional',
				'woocommerce' => false,
			),
			'ne-academic-program-card' => array(
				'class'       => AcademicProgramCardWidget::class,
				'title'       => __( 'Academic Program Card', 'nova-elements' ),
				'description' => __( 'Describe one study program with its degree, faculty, duration, credits and intake.', 'nova-elements' ),
				'category'    => 'institutional',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-academic-program-card' ) ),
				'style'       => 'institutional',
				'woocommerce' => false,
			),
			'ne-breadcrumbs' => array(
				'class'       => BreadcrumbsWidget::class,
				'title'       => __( 'Breadcrumbs', 'nova-elements' ),
				'description' => __( 'Show the path to the current page from WordPress context, with optional BreadcrumbList structured data.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-breadcrumbs' ) ),
				'style'       => 'navigation',
				'woocommerce' => false,
			),
			'ne-content-timeline' => array(
				'class'       => ContentTimelineWidget::class,
				'title'       => __( 'Content Timeline', 'nova-elements' ),
				'description' => __( 'Lay out dated milestones on a horizontal rail that scrolls in narrow containers.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-content-timeline' ) ),
				'style'       => 'navigation',
				'woocommerce' => false,
			),
			'ne-vertical-timeline' => array(
				'class'       => VerticalTimelineWidget::class,
				'title'       => __( 'Vertical Timeline', 'nova-elements' ),
				'description' => __( 'List dated events down a vertical rail, optionally alternating sides on wide screens.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-vertical-timeline' ) ),
				'style'       => 'navigation',
				'woocommerce' => false,
			),
			'ne-steps' => array(
				'class'       => StepsWidget::class,
				'title'       => __( 'Steps', 'nova-elements' ),
				'description' => __( 'Number the steps of a process and mark progress with completed, current and upcoming states.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-steps' ) ),
				'style'       => 'navigation',
				'woocommerce' => false,
			),
			'ne-navigation-menu' => array(
				'class'       => NavigationMenuWidget::class,
				'title'       => __( 'Navigation Menu', 'nova-elements' ),
				'description' => __( 'Render a WordPress menu with accessible dropdowns and a menu button on tablet or mobile.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-navigation-menu' ) ),
				'style'       => 'navigation',
				'script'      => 'navigation',
				'woocommerce' => false,
			),
			'ne-search-box' => array(
				'class'       => SearchBoxWidget::class,
				'title'       => __( 'Search Box', 'nova-elements' ),
				'description' => __( 'Add a labelled WordPress search form, optionally limited to one public content type.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-search-box' ) ),
				'style'       => 'navigation',
				'woocommerce' => false,
			),
			'ne-table-of-contents' => array(
				'class'       => TableOfContentsWidget::class,
				'title'       => __( 'Table of Contents', 'nova-elements' ),
				'description' => __( 'Build a linked outline from the page headings and highlight the section in view.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-table-of-contents' ) ),
				'style'       => 'navigation',
				'script'      => 'navigation',
				'woocommerce' => false,
			),
			'ne-content-slider' => array(
				'class'       => ContentSliderWidget::class,
				'title'       => __( 'Content Slider', 'nova-elements' ),
				'description' => __( 'Present slides with text, images and buttons on a swipeable track with optional, pausable autoplay.', 'nova-elements' ),
				'category'    => 'layout',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-content-slider' ) ),
				'style'       => 'navigation',
				'script'      => 'navigation',
				'woocommerce' => false,
			),
			'ne-hero-banner' => array(
				'class'       => HeroBannerWidget::class,
				'title'       => __( 'Hero Banner', 'nova-elements' ),
				'description' => __( 'Open a page with a headline, two buttons, short highlights and an image behind or beside the text.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-hero-banner' ) ),
				'style'       => 'hero',
				'woocommerce' => false,
			),
			'ne-call-to-action' => array(
				'class'       => CallToActionWidget::class,
				'title'       => __( 'Call to Action', 'nova-elements' ),
				'description' => __( 'Invite visitors to act with a headline, two buttons, a badge, and optional image or icon.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-call-to-action' ) ),
				'style'       => 'marketing',
				'woocommerce' => false,
			),
			'ne-pricing-table' => array(
				'class'       => PricingTableWidget::class,
				'title'       => __( 'Pricing Table', 'nova-elements' ),
				'description' => __( 'Compare up to four plans or fee options as cards with features and a highlighted plan.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-pricing-table' ) ),
				'style'       => 'marketing',
				'woocommerce' => false,
			),
			'ne-pricing-comparison' => array(
				'class'       => PricingComparisonWidget::class,
				'title'       => __( 'Pricing Comparison', 'nova-elements' ),
				'description' => __( 'Compare plans feature by feature in an accessible table that scrolls on narrow screens.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-pricing-comparison' ) ),
				'style'       => 'marketing',
				'woocommerce' => false,
			),
			'ne-countdown-timer' => array(
				'class'       => CountdownTimerWidget::class,
				'title'       => __( 'Countdown Timer', 'nova-elements' ),
				'description' => __( 'Count down to a deadline in the site time zone and show a message when it ends.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-countdown-timer' ) ),
				'style'       => 'marketing',
				'script'      => 'marketing',
				'woocommerce' => false,
			),
			'ne-progress-bar' => array(
				'class'       => ProgressBarWidget::class,
				'title'       => __( 'Progress Bar', 'nova-elements' ),
				'description' => __( 'Show progress toward one goal as a labelled bar.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-progress-bar' ) ),
				'style'       => 'marketing',
				'script'      => 'marketing',
				'woocommerce' => false,
			),
			'ne-circular-progress' => array(
				'class'       => CircularProgressWidget::class,
				'title'       => __( 'Circular Progress', 'nova-elements' ),
				'description' => __( 'Show percentages as labelled rings in a responsive grid.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-circular-progress' ) ),
				'style'       => 'marketing',
				'script'      => 'marketing',
				'woocommerce' => false,
			),
			'ne-counter' => array(
				'class'       => CounterWidget::class,
				'title'       => __( 'Counter', 'nova-elements' ),
				'description' => __( 'Highlight one figure with a prefix, suffix and label that counts up when visible.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-counter' ) ),
				'style'       => 'marketing',
				'script'      => 'marketing',
				'woocommerce' => false,
			),
			'ne-skill-bar' => array(
				'class'       => SkillBarWidget::class,
				'title'       => __( 'Skill Bar', 'nova-elements' ),
				'description' => __( 'List skills or ratings as labelled percentage bars.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-skill-bar' ) ),
				'style'       => 'marketing',
				'script'      => 'marketing',
				'woocommerce' => false,
			),
			'ne-statistics-grid' => array(
				'class'       => StatisticsGridWidget::class,
				'title'       => __( 'Statistics Grid', 'nova-elements' ),
				'description' => __( 'Present key figures in a responsive grid that counts up when visible.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-statistics-grid' ) ),
				'style'       => 'marketing',
				'script'      => 'marketing',
				'woocommerce' => false,
			),
			'ne-client-logo-grid' => array(
				'class'       => ClientLogoGridWidget::class,
				'title'       => __( 'Client Logo Grid', 'nova-elements' ),
				'description' => __( 'Display partner, client or accreditation logos in a responsive grid.', 'nova-elements' ),
				'category'    => 'marketing',
				'presets'     => array_keys( StylePresetRegistry::for_widget( 'ne-client-logo-grid' ) ),
				'style'       => 'marketing',
				'woocommerce' => false,
			),
		);
	}

	public function categories(): array {
		return array(
			'typography' => __( 'Content & Typography', 'nova-elements' ),
			'posts' => __( 'Blog & Posts', 'nova-elements' ),
			'cards' => __( 'Cards & Content Blocks', 'nova-elements' ),
			'interactive' => __( 'Interactive Elements', 'nova-elements' ),
			'media' => __( 'Media & Gallery', 'nova-elements' ),
			'marketing' => __( 'Business & Marketing', 'nova-elements' ),
			'layout' => __( 'Layout & Navigation', 'nova-elements' ),
			'institutional' => __( 'Education & Institutional', 'nova-elements' ),
		);
	}
}
