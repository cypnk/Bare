<?php declare( strict_types = 1 );
/**
 *  Bare: A single file directory-to-blog
 */


/**
 *  Check config.json for custom settings
 *  
 *  These need to be set here in index.php:
 */

/**
 *  Current directory
 */
define( 'ROOT',		\dirname( __DIR__ ) . \DIRECTORY_SEPARATOR );

/**
 *  Relative path based on current file location.
 */
define( 'PATH',		\realpath( \dirname( __FILE__ ) ) . \DIRECTORY_SEPARATOR );
// Use this instead if you keep scripts outside the web root
// define( 'PATH',	\realpath( \dirname( __FILE__, 2 ) ) . \DIRECTORY_SEPARATOR . 'htdocs' . \DIRECTORY_SEPARATOR );

// Main storage directory. Must be writable.
// *nix		: chmod -R 0755 /path/to/cache
// macOS	: chmod -R a-x,u=rwX,go=rX /path/to/cache
define( 'STORAGE_DIR',	ROOT . 'cache' . \DIRECTORY_SEPARATOR );
// Use this instead if you keep the cache outside the web root.
// define( 'STORAGE_DIR',	\realpath( \dirname( __FILE__, 2 ) ) . \DIRECTORY_SEPARATOR . 'cache' . \DIRECTORY_SEPARATOR );

// Non-writable folder to serve static files. Must be readable.
// *nix		: chmod -R 0644 /path/to/assets
// macOS	: chmod -R a-x,u=rw,go=r /path/to/assets
define( 'ASSET_DIR',	ROOT . 'assets' . \DIRECTORY_SEPARATOR );
// Use this instead if you keep static files outside the web root.
// define( 'ASSET_DIR',	\realpath( \dirname( __FILE__, 2 ) ) . \DIRECTORY_SEPARATOR . 'assets' . \DIRECTORY_SEPARATOR );


/**
 *  Templates and customization
 */

/**
 *  Template holder
 *  These HTML templates can be overridden in plugins
 */
define( 'TEMPLATES', <<<HTML

## Main page template
--- tpl_page ---
<!DOCTYPE html>
<html lang="{{page.lang}}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{page.title}}</title>

{loop:page.meta_tags as tag}
	{template:tpl_metatag tag="{{tag}}"}
{endloop}

{loop:page.head_links as link}
	{template:tpl_linktag link="{{link}}"}
{endloop}

{loop:page.feeds as feed}
	{template:tpl_linktag feed="{{feed}}"}
{endloop}

{loop:page.head_js as js}
	{template:tpl_jstag js="{{js}}"}
{endloop}

</head>
<body class="{{page.body_classes}}" {{page.extra}}>
{{page.body}}

{loop:page.body_js as js}
	{template:tpl_jstag js="{{js}}"}
{endloop}
</body>
</html>

## Standalone error page
--- tpl_error ---
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>{{error.code}} - {{error.title}}</title>
<style>
* { box-sizing: border-box; }
html {
	color: #34495E; 
	background: #efefef;
}

body {
	font: 400 1rem sans-serif; 
	text-align: center;
	line-height: 1.6;
}

h1 { 
	font-weight: 400; margin: 0; 
}

a { color: #415b76 }
a:active { color: #e74c3c }
a:hover{ color: #2c81ba }

.page {
	max-width: 600px;
	margin: auto;
	padding: 2rem;
}

.details {
	margin-top: 1rem;
	color: #666;
	font-size: 0.9rem;
}
</style>
</head>

<body>
<div class="page">
	<h1>{{error.code}} - {{error.title}}</h1>
	<p>{{error.message}}</p>
	
	{if:error.details} <div class="details">{{error.details}}</div> {endif}
</div>
</body>
</html>

## RSS Feed template
--- tpl_feed_rss ---
<?xml version="1.0" encoding="UTF-8" ?>
<rss version="2.0">
<channel>
	<title>{{meta.title}}</title>
	<link>{{meta.link}}</link>
	<description>{{meta.description}}</description>
	
	{loop:items as item}
	<item>
		<title>{{item.title}}</title>
		<link>{{item.link}}</link>
		<description><![CDATA[{{item.content}}]]></description>
		<pubDate>{{item.published}}</pubDate>
	</item>
	{endloop}
</channel>
</rss>

## Atom Feed template
--- tpl_feed_atom ---
<?xml version="1.0" encoding="UTF-8" ?>
<feed xmlns="http://www.w3.org/2005/Atom">
	<title>{{meta.title}}</title>
	<id>{{meta.link}}</id>
	<updated>{{meta.updated}}</updated>
	<link href="{{meta.link}}" rel="self" />
	
	{loop:items as item}
	<entry>
		<title>{{item.title}}</title>
		<id>{{item.id}}</id>
		<link href="{{item.link}}" />
		<updated>{{item.updated}}</updated>
		<published>{{item.published}}</published>
		{if:item.author}<author><name>{{item.author}}</name></author>{endif}
		{loop:item.categories as cat}
			<category term="{{cat}}" />
		{endloop}
		<content type="html"><![CDATA[{{item.content}}]]></content>
	</entry>
	{endloop}
</feed>

## General link tag
--- tpl_linktag ---
<link
	{if:link.rel}rel="{{link.rel}}"{endif}
	{if:link.href}href="{{link.href}}"{endif}
	{if:link.type}type="{{link.type}}"{endif}
	{if:link.media}media="{{link.media}}"{endif}
	{if:link.crossorigin}crossorigin="{{link.crossorigin}}"{endif}
	{if:link.integrity}integrity="{{link.integrity}}"{endif}
	{if:link.hreflang}hreflang="{{link.hreflang}}"{endif}
	{if:link.sizes}sizes="{{link.sizes}}"{endif}
	{if:link.as}as="{{link.as}}"{endif}
	{if:link.referrerpolicy}referrerpolicy="{{link.referrerpolicy}}"{endif}
	
	{loop:link.data as val key="k"} data-{{k}}="{{val}}" {endloop} />

# Meta HTML
--- tpl_metatag ---
<meta
	{if:tag.name}name="{{tag.name}}"{endif}
	{if:tag.property}property="{{tag.property}}"{endif}
	{if:tag.http_equiv}http-equiv="{{tag.http_equiv}}"{endif}
	{if:tag.charset}charset="{{tag.charset}}"{endif}
	{if:tag.itemprop}itemprop="{{tag.itemprop}}"{endif}
	{if:tag.content}content="{{tag.content}}"{endif}
	{if:tag.scheme}scheme="{{tag.scheme}}"{endif}
	
	{loop:tag.data as val key="k"} data-{{k}}="{{val}}" {endloop} />

# JavaScript tag
--- tpl_jstag ---
<script src="{{js.src}}"
	{if:js.async}async{endif}
	{if:js.defer}defer{endif}
	{if:js.module}type="module"{endif}
	{if:js.crossorigin}crossorigin="{{js.crossorigin}}"{endif}
	{if:js.integrity}integrity="{{js.integrity}}"{endif}
	{if:js.referrerpolicy}referrerpolicy="{{js.referrerpolicy}}"{endif}
	
	{loop:js.data as val key="k"} data-{{k}}="{{val}}" {endloop} ></script>


## Page navigation 
--- tpl_navigation ---
<nav class="{{nav.classes.wrap}}">
<ul class="{{nav.classes.ul}}">{loop:nav.items as item}
	<li class="{{nav.classes.item}}{if:item.active} active{endif}">
		<a href="{{nav.classes.link}}">{{item.label}}</a></li>{endloop}</ul>
</nav>


## General page heading
--- tpl_page_heading ---
{hook:page.before_heading_block}
<header class="{{page.classes.heading}}">
<div class="{{page.classes.h_wrap}}">
{hook:page.before_heading}
<h1 class="{{page.classes.title}}">
	<a href="{{heading.home}}" class="{{heading.classes.title_link}}">{{heading.title}}</a>
</h1>
<p class="{{page.classes.tagline}}">{{heading.tagline}}</p>
{template:tpl_navigation links="{{heading.links}}"}
<div class="{{heading.classes.search_wrap}}">
	{hook:page.search_form}
</div>
{hook:page.after_heading}
</div>
</header>{hook:page.after_heading_block}


## Page footer component
--- tpl_page_footer ---
{hook:footer.before_block}
<footer class="{{footer.classes.block}}">
<div class="{{footer.classes.wrap}}">
	{hook:nav.footer}
</div>
</footer>{hook:footer.after_block}


## Archive and index pagination
-- tpl_pagination --
{hook:page.before_pagination}
<nav class="pagination">
	{if:prev_page}
	<a class="prev" href="{{base_url}}/page{{prev_page}}">
		&larr; {lang:archive:previous}
	</a>
	{endif}
	
	{if:next_page}
	<a class="next" href="{{base_url}}/page{{next_page}}">
		{lang:archive:next} &rarr;
	</a>
	{endif}
	
	{if:!prev_page && !next_page}
		<span>{lang:archive:no_more_pages}</span>
	{endif}
</nav>{hook:page.after_pagination}


## Next/Previous post pagination on single posts
-- tpl_nextprev --
{hook:post.before_nextprev}
<nav class="post-nav">
{hook:post.next_prev(post_id="{{post.id}}")}

{if:prev_post}
<a class="prev-post" href="{{prev_post.post_path}}">&larr; {{prev_post.title}}</a>
{endif}

{if:next_post}
<a class="next-post" href="{{next_post.post_path}}">{{next_post.title}} &rarr;</a>
{endif}

{if:!prev_post && !next_post}
<span>{lang:links:no_navigation}</span>
{endif}

{endhook}
</nav>{hook:post.after_nextprev}



## Form anti-XSRF hidden inputs (required on all forms)
--- tpl_input_xsrf ---
{if:form.nonce}<input type="hidden" name="nonce" value="{{form.nonce}}">{endif}
{if:form.nonce}<input type="hidden" name="token" value="{{form.token}}">{endif}
{if:form.nonce}<input type="hidden" name="meta" value="{{form.meta}}">{endif}


## Search form
--- tpl_search_form ---
{hook:search.before_form}<form action="{{search.action}}" 
	method="{{search.method}}"
	class="{{search.classes.form}}">
	<fieldset class="{{search.classes.fieldset}}">
{hook:search.before_input}<input type="search" name="find"
	placeholder="{lang:forms:search_placeholder}"
	class="{{search.classes.input}}"
	required>{hook:search.after_input}
{hook:search.before_button}<input type="submit"
	class="{{search.classes.button}}"
	value="{lang:forms:search:button}">{hook:search.after_button}
	</fieldset>
</form>{hook:search.after_form}


## No posts to dipsplay
--- tpl_noposts ---
<div class="{{post.classes.none_wrap}}">
	<p>{lang:errors:noposts}</p>
</div>


## General post template
--- tpl_post ---
{hook:post.before_block}
<article class="{{post.classes.block}}">{hook:post.before}
	<div class="{{post.classes.wrap}}">{hook:post.before_heading}
		<header class="{{post.classes.heading}}">
			<div class="{{post.classes.heading_wrap}}">
				<h2 class="{{post.classes.title}}">
					<a href="{{post.permalink}}" class="{{post.classes.title_link}}">{{post.title}}</a>
				</h2>
				<time datetime="{{post.date_utc}}" class="{{post.classes.pub}}">{{post.date_stamp}}</time>
				{if:read_time}<span class="{{post.classes.readtime}}">{read_time}</span>{endif}
			</div>
		</header>
		{hook:post.before_body}
		<div class="{{post.classes.body_wrap}}">
			<div class="{{post.classes.body}}">{{post.post_content}}</div>
		</div>
		<div class="{{post.classes.tags.wrap}}">
			<nav class="{{post.classes.tags.nav}}">
				<span class="{{post.classes.tags.heading}}">{lang:headings:tags}</span>
				<ul class="{{post.classes.tags.ul}}">
					{loop:post.tags as tag}
					<li class="{{post.classes.tags.item}}">
						<a href="/tags/{{tag.slug}}"
							classes="{{post.classes.tags.link}}">{{tag.term}}</a>
					</li>
					{endloop}
				</ul>
			</nav>
		</div>
		{hook:search.related_posts(post_id="{{post.id}}")}
		<p>{lang:post:no_related}</p>
		{endhook}
		<nav class="{{post.classes.nextprev}}">
			{hook:post.next_prev(post_id="{{post.id}}")}
			<span>{lang:links:no_navigation}</span>
			{endhook}
		</nav>
	{hook:post.after_body}
	</div>
{hook:post.after}
</article>{hook:post.after_block}


## Post index item
--- tpl_post_item ---
{hook:post.before_item}
<article class="{{post.classes.block}}">{hook:post.before}
	<div class="{{post.classes.wrap}}">{hook:post.before_heading}
		<header class="{{post.classes.heading}}">
			<div class="{{post.classes.heading_wrap}}">
				<h2 class="{{post.classes.title}}">
					<a href="{{post.permalink}}" class="{{post.classes.title_link}}">{{post.title}}</a>
				</h2>
				<time datetime="{{post.date_utc}}" class="{{post.classes.pub}}">{{post.date_stamp}}</time>
				{if:read_time}<span class="{{post.classes.readtime}}">{read_time}</span>{endif}
			</div>
		</header>{hook:post.before_body}
		<div class="{{post.classes.body_wrap}}">
			<div class="{{post.classes.body}}">{{post.post_content}}</div>
		</div>
		<div class="{{post.classes.tags.wrap}}">
			<nav class="{{post.classes.tags.nav}}">
				<span class="{{post.classes.tags.heading}}">{lang:headings:tags}</span>
				<ul class="{{post.classes.tags.ul}}">
					{loop:post.tags as tag}
					<li class="{{post.classes.tags.item}}">
						<a href="/tags/{{tag.slug}}"
							classes="{{post.classes.tags.link}}">{{tag.term}}</a>
					</li>
					{endloop}
				</ul>
			</nav>
		</div>
	{hook:post.after_body}
	</div>
{hook:post.after}
</article>{hook:post.after_item}


## Post on full listing indexes
--- tpl_post_index ---
{hook:index.before_posts}
{loop:index.posts as post}
	{template:tpl_post_item post="{{post}}"}
{endloop}{hook:index.after_posts}


## Post tag container on index pages
--- tpl_index_tagwrap ---
<nav class="{tag_index_wrap_classes}">
	<span class="{tag_index_heading_classes}">{lang:headings:tags}</span> 
	<ul class="{tag_index_ul_classes}">{tags}</ul></nav>


## Main navigation menu link container
--- tpl_mainnav_wrap ---
<nav class="{main_nav_classes}"><ul>{links}</ul></nav>



## Link for main homepage link on navigation menues
--- tpl_home_link ---
<li class="{nav_home_link_classes}">
	<a href="{url}" class="{nav_home_link_a_classes}">{text}</a>
</li>


## Individual post link wrapper on archive indexes
--- tpl_index_taglink ---
<li class="{tag_index_item_classes}">
	<a href="{url}" class="{tag_index_item_a_classes}">{text}</a>
</li>


## Previously published and next, chronological page preview wrapper
--- tpl_siblingnav ---
<div class="{{post.classes.siblings.wrap}}">
	<nav class="{{post.classes.sibling.nav}}">
		<ul class="{{post.classes.sibling.ul}}">
			{loop:post.siblings as sibling}
				<li class="{{post.classes.siblings.item}}">
					<a href="{{sibling.permalink}}" 
						class="{{post.classes.siblings.link">{{sibling.title}}</a>
				</li>
			{endloop}
		</ul>
	</nav>
</div>


## Related posts wrapper on single post views
--- tpl_related_posts ---
<div class="{{post.classes.related.wrap}}">
	<h3 class="{{post.classes.related.h}}">{lang:headings:related}</h3>
	<nav class="{{post.classes.related.nav}}">
		<ul class="{{post.classes.related.ul}}">
			{loop:posts as post}
			<li class="{{post.classes.related.item}}">
				<a href="{{post.permalink}}" class="{{post.classes.related.link}}">
					<span class="{{post.classes.related.title}}">{{post.title}}</span>
					<time datetime="{{post.date_utc}}" class="{{post.classes.related.pub}}">{{post.date_stamp}}</time>
				</a>
			</li>
			{endloop}
		</ul>
	</nav>
</div>


## Archive ndex page listing wrapper
--- tpl_index_wrap ---
<div class="{{post.classes.index.wrap}}">
	<ul class="{{post.classes.index.ul}}">
		
	</ul>
</div>


## Index page post link wrapper
--- tpl_index ---
<li class="{post_index_item_classes}">
	<time datetime="{date_utc}">{date_stamp}</time> 
	<a href="{permalink}">{title}</a> {read_time} {tags}
</li>


## Index page separation header (I.E. Archive Year)
--- tpl_index_header ---
<li class="{post_index_header_classes}">
	<h3 class="{post_index_header_h_classes}">{title}</h3>
</li>


## Embedded code
--- tpl_codeblock ---
<pre class="{code_wrap_classes}"><code class="{code_classes}">{code}</code></pre>


--- tpl_codeinline ---
<code class="{code_classes}">{code}</code>


## Footnotes
--- tpl_footnote_wrap ---
<nav class="{footnote_nav_classes}">
	<ul class="{footnote_ul_classes}">{footnotes}</ul>
</nav>


--- tpl_footnote_back ---
<a href="#{link}-link" class="{footnote_ba_classes}">{phrase}</a>


--- tpl_footnote ---
<li id="{id}-ref" class="{footnote_phrase_classes}">
	<sup>{backlinks}</sup>: <span 
		class="{footnote_def_classes}">{footnote}</span>
</li>


--- tpl_footlink ---
<sup class="{footnote_s_classes}"><a class="{footnote_a_classes}" href="#{link}-ref" id="{id}-link">[{phrase}]</a></sup>



## Language placeholders
--- tpl_previous ---
{lang:nav:previous}

--- tpl_next ---
{lang:nav:next}

--- tpl_home ---
{lang:nav:home}



##
##  Table formatting
##

## Table formatting
--- tpl_table ---
<table class="{table_classes}">
	<thead class="{table_header_classes}">{thead}</thead>
	<tbody class="{table_body_classes}">{tbody}</tbody>
	<tfoot class="{table_footer_classes}">{tfoot}</tfoot>
</table>


## Table without headers but with footers
--- tpl_table_nh ---
<table class="{table_classes}">
	<tbody class="{table_body_classes}">{tbody}</tbody>
	<tfoot class="{table_footer_classes}">{tfoot}</tfoot>
</table>


## Table without footers but with headers
--- tpl_table_nf ---
<table class="{table_classes}">
	<thead class="{table_header_classes}">{thead}</thead>
	<tbody class="{table_body_classes}">{tbody}</tbody>
</table>


## Table without heading or footers
--- tpl_table_nh_nf ---
<table class="{table_classes}">
	<tbody class="{table_body_classes}">{tbody}</tbody>
</table>


## Ordinary row 
--- tpl_table_row ---
<tr class="{table_row_classes}">{cells}</tr>


## Odd row
--- tpl_table_row_odd ---
<tr class="{table_row_odd_classes}">{cells}</tr>


## Even row
--- tpl_table_row_even']= <<<HTML
<tr class="{table_row_even_classes}">{cells}</tr>


## Heading cell
--- tpl_table_h_cell ---
<th class="{table_th_classes} {align}" align="{align}">{data}</th>


## Ordinary cell 
--- tpl_table_cell ---
<td class="{table_td_classes} {align}" align="{align}">{data}</td>



##
##  Embeded media templates
##

## Embedded video with preview
--- tpl_audio_embed ---
<div class="media"><audio src="{src}" preload="none" controls></audio></div>


## Embedded video without preview
--- tpl_video_np_embed ---
<div class="media">
	<video width="560" height="315" src="{src}" preload="none" controls>{detail}</video>
</div>


## Embedded video with preview
--- tpl_video_embed ---
<div class="media">
	<video width="560" height="315" src="{src}" preload="none" poster="{preview}" controls>{detail}</video>
</div>


## Video caption track without language
--- tpl_cc_nl_embed ---
<track kind="subtitles" src="{src}" {default}>


## Video caption with language
--- tpl_cc_embed ---
<track label="{label}" kind="subtitles" srclang="{lang}" src="{src}" {default}>


##
##  Hosted media templates
##
 
## YouTube video wrapper
--- tpl_youtube ---
<div class="media">
	<iframe width="560" height="315" frameborder="0" 
		sandbox="allow-same-origin allow-scripts" 
		src="https://www.youtube.com/embed/{src}?start={time}" 
		allow="encrypted-media;picture-in-picture" 
		loading="lazy" allowfullscreen></iframe>
</div>


## Vimeo video wrapper
--- tpl_vimeo ---
<div class="media">
	<iframe width="560" height="315" frameborder="0" 
		sandbox="allow-same-origin allow-scripts" 
		src="https://player.vimeo.com/video/{src}" 
		allow="picture-in-picture" loading="lazy" 
		allowfullscreen></iframe>
</div>


## Peertube video wrapper (requires 'src_host' to be added to frame_whitelist)
--- tpl_peertube ---
<div class="media">
	<iframe width="560" height="315" frameborder="0" 
		sandbox="allow-same-origin allow-scripts" 
		src="https://{src_host}/videos/embed/{src}" 
		allow="picture-in-picture" loading="lazy" 
		allowfullscreen></iframe>
</div>


## Internet Archive video wrapper
--- tpl_archiveorg ---
<div class="media">
	<iframe width="560" height="315" frameborder="0" 
		sandbox="allow-same-origin allow-scripts" 
		src="https://archive.org/embed/{src}" 
		allow="picture-in-picture" loading="lazy" 
		allowfullscreen></iframe></div>


## LBRY/Odysee video wrapper
--- tpl_lbry ---
<div class="media">
	<iframe width="560" height="315" frameborder="0" 
		sandbox="allow-same-origin allow-scripts" 
		src="https://{src_host}/$/embed/{slug}/{src}" 
		allow="picture-in-picture" loading="lazy" 
		allowfullscreen></iframe>
</div>


## Playeur video wrapper
--- tpl_playeur ---
<div class="media">
	<iframe width="560" height="315" frameborder="0" 
		sandbox="allow-same-origin allow-scripts" 
		allow="encrypted-media;picture-in-picture"
		src="https://playeur.com/embed/{src}?t={time}" 
		loading="lazy" allowfullscreen></iframe>
</div>

## Done
--- tpl_done ---
<!-- done -->


HTML
); // End of templates


// CSS class paceholders
define( 'TEMPLATE_CLASSES', <<<JSON
{ 
	"nav"	: {
		"classes" : {
			"wrap"	: "",
			"ul"	: "",
			"item"	: "",
			"link"	: ""
		}
	},
	"page"	: {
		"classes"	: {
			"heading"	: "",
			"h_wrap"	: "content",
			"block"		: "",
			"title"		: "",
			"title_link"	: "",
			"tagline"	: ""
		}
	},
	"search" : {
		"classes"	: {
			"form"		: "",
			"input"		: "",
			"button"	: ""
		}
	},
	"post" : {
		"classes" : { 
			"index"	: {
				"wrap"	: "content",
				"ul"	: "index"
			}, 
			"siblings" : {
				"wrap"	: "content",
				"nav"	: "siblings",
				"ul"	: "",
				"item"	: "",
				"link"	: ""
			},
			"tags"	: {
				"wrap"		: "",
				"nav"		: "tags",
				"heading"	: "",
				"ul"		: "tags",
				"item"		: "",
				"link"		: ""
			},
			"related" : {
				"wrap"	: "",
				"h"	: "",
				"nav"	: "",
				"ul"	: "",
				"item"	: "",
				"link"	: "",
				"title"	: "",
				"pub"	: ""
			},
			"block"		: "",
			"wrap"		: "",
			"pub"		: "",
			"body_wrap"	: "content",
			"readtime"	: "readtime",
			"heading_wrap"	: "content",
			"related_wrap"	: "related",
			"related_ul"	: "related",
			"none_wrap"	: "content"
		}
	},
	"footer" : {
		"classes" : {
			"wrap"		: "content"
		}
	}
}
JSON
);


/**********************************************************************
 *                      Caution editing below
 **********************************************************************/

/**
 *  @class Single instance helper
 */
abstract class Instance {
	
	public static function instance() : static {
		static $_single; 
		
		if ( isset( $_single ) ) { return $_single; }
		
		$args		= \func_get_args();
		$class		= static::class;
		
		$_single	= 
		\method_exists( $class, 'create' ) 
			? ( empty( $args ) 
				? \call_user_func( [ $class, 'create' ] )
				: \call_user_func_array( [ $class, 'create' ], $args )
			)
			: ( empty( $args ) ? new $class() : new $class( ...$args ) );
		
		return $_single;
	}
}


/**
 *  @class Runtime configuration getter
 */
final class Environment {
	
	/**
	 *  List of required and optional libraries
	 */
	const FUNCTIONS	= [
		'required' => [
			'libxml_clear_errors'	=> 'libxml',
			'mime_content_type'	=> 'fileinfo',
			'mb_strlen'		=> 'mbstring'
		],
		'optional' => [ 
			'normalizer_normalize'	=> 'intl',
			'imagecreatetruecolor'	=> 'GD',
			'mail'			=> 'mail'
		]
	];
	
	/**
	 *  @var array<string, array> List of missing functions and associated libraries
	 */
	private static array	$missing;
	
	/**
	 *  @var array Running list of user-defined functions
	 */
	private static array	$functions;
	
	/**
	 *  @var array Currently loaded PHP extensions
	 */
	protected static array	$extensions;
	
	/**
	 *  @var bool This is running in DEBUG_MODE set to true
	 */
	private static bool	$debug_mode;

	/**
	 *  @var bool PDO with SQLite is available
	 */
	private static bool	$has_pdo;
	
	/**
	 *  @var string Application root
	 */
	private static string	$root_dir;
	
	/**
	 *  @var string Main writable directory
	 */
	private static string	$storage_dir;
	
	/**
	 *  @var string Main serving directory for static assets
	 */
	private static string	$asset_dir;
	
	/**
	 *  @var string Startup sequence data logging file
	 */
	private static string	$startup_log;
	
	/**
	 *  @var string Page visit access log
	 */
	private static string	$access_log;
	
	/**
	 *  Constant value by string
	 *  
	 *  @param string	$name		Constant label
	 *  @param string	$default	Fallback when constant doesn't exist
	 *  @return mixed
	 */
	public static function get_constant( string $name, mixed $default = null ) : mixed {
		return \defined( $name ) ? \constant( $name ) : $default;
	}
	
	/**
	 *  List of all user defined constants
	 *  
	 *  @return array
	 */
	public static function get_all_constants() : array {
		return \get_defined_constants( true )['user'] ?? [];
	}
	
	/**
	 *  Currently running extensions
	 *  
	 *  @return array
	 */
	public static function extensions() : array {
		// Currently running extensions
		static::$extensions	??= \get_loaded_extensions();
		return static::$extensions;
	}
	
	/**
	 *  Get list of current user-defined functions
	 *  
	 *  @param bool		$update		Force cache refresh
	 *  @param string|array	$filter		Function parameter filter
	 *  @return array
	 */
	public static function functions( 
		bool		$update	= false,
		string|array	$filter = ''
	) : array {
		if ( $update || !isset( static::$functions ) ) {
			static::$functions = \get_defined_functions()['user'];
			// TODO: Reflection filter/sort using $filter
		}
		return static::$functions;
	}
	
	/**
	 *  Consistent trailing slash
	 *  
	 *  @param string	$path		File or folder full path
	 */
	public static function normalize_path( string $path ) : string {
		$path	= \trim( $path );
		$pfx	= 
		\str_starts_with( '/', $path ) || 
		\str_starts_with( '\\', $path );
		
		$path	= \trim( $path, '\\/' ) . \DIRECTORY_SEPARATOR;
		return $pfx ? \DIRECTORY_SEPARATOR . $path : $path;
	}
	
	/**
	 *  Current application folder
	 *  
	 *  @return string
	 */
	public static function root_dir() : string {
		static::$root_dir ??= static::normalize_path( ROOT );
		return static::$root_dir;
	}
	
	/**
	 *  Main writable directory
	 *  
	 *  @return string
	 */
	public static function storage_dir() : string {
		static::$storage_dir ??= static::normalize_path( 
			( string ) static::get_constant( 
			'STORAGE_DIR', 
			static::root_dir() . 'data' 
		) );
		
		return static::$storage_dir;
	}
	
	/**
	 *  Static content file location for direct serving
	 *  
	 *  @return string
	 */
	public static function asset_dir() : string {
		static::$asset_dir ??= static::normalize_path( 
			( string ) static::get_constant( 
			'ASSET_DIR', 
			static::root_dir() . 'assets'
		) );
		
		return static::$asset_dir;
	}
	
	/**
	 *  Application initial status full log path
	 *  
	 *  @return string
	 */
	public static function startup_log() : string {
		static::$startup_log ??= \defined( 'STARTUP_LOG' ) 
			? ( string ) \constant( 'STARTUP_LOG' )
			: static::storage_dir() . 'startup.log';
		
		return static::$startup_log;
	}
	
	/**
	 *  Visitor full log path
	 *  
	 *  @return string
	 */
	public static function access_log() : string {
		static::$access_log ??= \defined( 'ACCESS_LOG' )
			? ( string ) \constant( 'ACCESS_LOG' )
			: static::storage_dir() . 'access.log';
		
		return static::$access_log;
	}
	
	/**
	 *  Check if application is running in development
	 *  
	 *  @return bool
	 */
	public static function debug_mode() : bool {
		static::$debug_mode ??= \defined( 'DEBUG_MODE' ) ? 
			( bool ) \constant( 'DEBUG_MODE' ) 
			: false;
		
		return static::$debug_mode;
	}
	
	/**
	 *  Check if PDO is loaded and SQLite is available (most common configuration)
	 *  
	 *  @return bool
	 */
	public static function has_pdo_sqlite() : bool {
		static::$has_pdo ??= 
		\extension_loaded( 'pdo' ) && 
			\in_array( 'sqlite', \PDO::getAvailableDrivers(), true );
		
		return static::$has_pdo;
	}
	
	/**
	 *  Check if script was called via command line
	 *  
	 *  @return bool
	 */
	public static function is_cli() : bool { return 'cli' === \PHP_SAPI; }
	
	/**
	 *  Function and associated library checker
	 *  
	 *  @return array
	 */
	public static function missing_libs() : array {
		if ( isset( static::$missing ) ) { return static::$missing; }
		
		static::$missing	= [ 'required' => [], 'optional' => [] ];
		foreach ( static::FUNCTIONS['required'] as $f => $name ) {
			if ( !\function_exists( $f ) ) { static::$missing['required'][] = $name; }
		}
		
		foreach ( static::FUNCTIONS['optional'] as $f => $name ) {
			if ( !\function_exists( $f ) ) { static::$missing['optional'][] = $name; }
		}
		
		return static::$missing;
	}
	
	/**
	 *  Check for function availability
	 *  
	 *  @param string	$func		Function name
	 *  @return bool			True If the function isn't available 
	 */
	public static function missing( string $func ) : bool {
		static $fn	= [];
		$fn[$func]	??= !\function_exists( $func );
		
		return $fn[$func];
	}
}


/**
 *  @class Errors and messaging
 */
final class Errors {
	
	public function __construct() {}
	
	/**
	 *  @param array $data	Raw context $data
	 *  @return string
	 */
	public static function encode( array $data ) : string {
		return \json_encode( 
			$data, 
			\JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES 
		) ?: '{}';
	}
	
	/**
	 *  Callable context information helper
	 *  
	 *  @param mixed	$val		Callable detail
	 */
	public static function describe_callable( mixed $val ) : string {
		if ( \is_string( $val ) ) {
			return "[Function: {$val}]";
		}
		
		if ( \is_array( $val ) ) {
			[ $subject, $method ] = $val;
			$class = 
			\is_object( $subject ) 
				? \get_class( $subject )
				: ( string ) $subject;
			return "[Method: {$class}::{$method}]";
		}
		if ( $val instanceof \Closure ) { return '[Closure]'; }
		
		// Something else?
		return '[Callable]';
	}
	
	/** 
	 *  Execution debug detail formatting helper
	 *  
	 *  @param array	$context	Callable detail
	 *  @return string
	 */
	public static function debug_summary( mixed $context ) : string {
		$mapped		= 
		\array_map( static function( $val ) {
			if ( \is_callable( $val ) ) { 
				return static::describe_callable( $val );
			}
			
			if ( \is_object( $val ) ) { 
				return '[Object: ' . \get_class( $val ) . ']'; 
			}	
			if ( \is_resource( $val ) ) { 
				return '[Resource: ' . \get_resource_type( $val ) . ']'; 
			}
			
			return $val;
		}, $context );
		return static::encode( $mapped );
	}
	
	/**
	 *  Begin error handling scope with this instance
	 *  
	 *  @return array			Previous reporting and handler, if any
	 */
	public function start_scope() : array {
		$prev_report	= \error_reporting();
		\error_reporting( \E_ALL );
		
		$prev_handler	= 
		\set_error_handler( function( $severity, $message, $file, $line ) : bool {
			// Fallthrough if supressesd
			if ( !( \error_reporting() & $severity ) ) { return false; }
			
			throw new 
			\ErrorException( $message, 0, $severity, $file, $line );
		} );
		return [ $prev_report, $prev_handler ];
	}
	
	/**
	 *  End current error handling scope
	 *  
	 *  @param array	$scope		Previous error reporting and handler in that order
	 */
	public function end_scope( array $scope ) : void {
		[ $prev_report, $prev_handler ]	= $scope;
		\error_reporting( $prev_report );
		
		if ( \is_callable( $prev_handler ) ) {
			\set_error_handler( $prev_handler );
			return;
		}
		
		\restore_error_handler();
	}
	
	/**
	 *  Debugging trace formatter
	 *  
	 *  @param string	$message	Context message
	 *  @param array	$context	Trace path or message detail
	 */
	public function trace( string $message, array $context = [] ) : void {
		$ctx	= 
		empty( $context ) 
			? ''
			: ' ' . static::encode( $context );
			
		\error_log( \sprintf(
			"[TRACE] %s %s%s\n",
			\date( 'Y-m-d H:i:s' ),
			$message,
			$ctx
		) );
	}
	
	/**
	 *  Generic user-facing error page
	 */
	public static function end_page( int $code = 500, ?string $msg = null ) : never {
		while ( \ob_get_level() > 0 ) { \ob_end_clean(); }
		
		// Command line error? Do nothing else, but exit
		if ( 'cli' === \PHP_SAPI ) { 
			\fwrite( \STDERR, ( $msg ?? 'Application error' ) . \PHP_EOL );
			exit( 1 ); 
		}
		
		// Web error
		if ( !\headers_sent() ) {
			\http_response_code( $code );
			\header( 'Content-Type: text/html; charset=utf-8' );
		}
		
		$msg	??= 
		match( $code ) {
			400		=> 'Invalid request',
			401, 403	=> 'Access denied',
			404		=> 'Page not found',
			405		=> 'Method not allowed',
			default		=>
			'An unexpected error occurred. Please try again later.'
		};
		exit( \htmlspecialchars( $msg, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8' ) );
	}
	
	/**
	 *  Centralized exception handler
	 *  
	 *  @param Throwable	$e	Generic capture
	 */
	public function handler( \Throwable $e ) : never {
		static $handling	= false;
		$class			= \get_class( $e );
		
		if ( $handling ) {
			\error_log( 
				"[FATAL] Recursive exception ( {$class} ): " . 
				$e->getMessage()
			);
			exit( 1 );
		}
		
		$handling		= true;
		$log			= 
		\sprintf(
			"[ERROR] %s %s: %s in %s on line %d\nStack trace:\n%s\n",
			\date( 'Y-m-d H:i:s' ),
			$class,
			$e->getMessage(),
			$e->getFile(),
			$e->getLine(),
			$e->getTraceAsString()
		);
		
		$log	.= 
		"Request: " . ( $_SERVER['REQUEST_METHOD'] ?? 'CLI' ) . " " .
		\htmlspecialchars( $_SERVER['REQUEST_URI'] ?? '' ) . "\n";
		
		\error_log( $log );
		static::end_page( 500 );
	}
}


/**
 *  @class Application startup preparation
 */
final class Startup {
	
	/**
	 *  @var bool Run startup sequence in debug mode if true
	 */
	private readonly bool	$debug_mode;
	
	public function __construct( private readonly Errors $errors ) {
		// Errors class handles exceptions
		\set_exception_handler( [ $errors, 'handler' ] );
		
		$this->debug_mode = Environment::debug_mode();
	}
	
	/**
	 *  Runtime prerequisites and directory settings checks 
	 */
	private function sanity() : void {
		$err		= [];
		$storage	= Environment::storage_dir();
		$assets		= Environment::asset_dir();
		foreach ( [ $storage, $assets ] as $dir ) {
			if ( !\is_dir( $dir ) || !\is_readable( $dir ) ) {
				$err[] = "Invalid or inaccessible directory, {$dir}";
				continue;
			}
			
			if ( !\is_writable( $storage ) ) {
				$err[] = "Storage directory exists, but is not writable";
			}
		}
		
		$missing	= Environment::missing_libs();
		
		if ( !empty( $missing['required'] ) ) {
			$miss	= \implode( ', ', $missing['required'] );
			$err[]	= "Required extension(s) '{$miss}' missing";
		}
		
		if ( !Environment::has_pdo_sqlite() ) {
			$err[] = 'PDO SQLite driver is not installed or enabled';
		}
		
		if ( $this->debug_mode && !empty( $missing['optional'] ) ) {
			$this->errors->trace( 'Optional extensions missing', [ 
				'functions' => \implode( ', ', $missing['optional'] )
			] );
		}
		
		if ( empty( $err ) ) { return; }
		
		throw new
		\RuntimeException( "The following errors have occured: " . \implode( '. ', $err ) );
	}
	
	/**
	 *  Prepare background environment, clear buffers and set exception handling
	 */
	public function initialize() : void {
		// Core runs on UTC
		\date_default_timezone_set( 'UTC' );
		
		// Clear buffers
		while ( \ob_get_level() > 0 ) { \ob_end_clean(); }
		
		// Errors class handles exceptions
		\set_exception_handler( [ $this->errors, 'handler' ] );
		
		$this->sanity();
		
		if ( $this->debug_mode ) { 
			$this->errors->trace( 'Startup', [
				'method'	=> $_SERVER['REQUEST_METHOD'] ?? 'unknown',
				'uri'		=> $_SERVER['REQUEST_URI'] ?? '/',
				'is_cli'	=> Environment::is_cli(),
			] );
		}
	}
}


/**
 *  @class Dependency injection helper
 */
final class Container extends Instance {
	
	/**
	 *  @var array<string, mixed> Instantiated objects and callables
	 */
	private array $stack		= [];
	
	/**
	 *  @var array<array<string, callable-string>> Parsed definitions
	 */
	private array $defs		= [];
	
	/**
	 *  @var array<string, bool> Circular reference/dependency check
	 */
	private array $processing	= [];
	
	public function __construct() {}
	
	/**
	 *  Error message formatting helper
	 *  
	 *  @param string	$msg	Formatted error message 
	 */
	private function referror( string $msg ) : never {
		$keys	= \array_keys( $this->processing );
		$path	= \implode( '->', $keys ) ?: 'Empty';
		
		throw new
		\RuntimeException( $msg . " | Processing path: {$path}" );
	}
	
	/**
	 *  Bind named abstract interface to single instance concrete implementation
	 *  
	 *  @param string	$abstract	Interface name
	 *  @param string	$concrete	Class implementation
	 */
	public function bind( string $abstract, string $concrete ) : void {
		if ( !\interface_exists( $abstract ) ) {
			$this->referror( "Interface {$abstract} not found" );
		}
		
		if ( !\class_exists( $concrete ) ) {
			$this->referror( "Unable to bind {$abstract} to non-existent class {$concrete}" );
		}
		
		if ( !\is_subclass_of( $concrete, $abstract ) ) {
			$this->referror( "Class {$concrete} does not implement {$abstract}" );
		}
		
		$this->defs[$abstract]	= [
			'type'	=> 'singleton',
			'value'	=> $concrete
		];
	}
	
	/**
	 *  Extract interfaces from class and bind to implementations
	 *  
	 *  @param string	$class		Class name to process (must exist)
	 */
	public function autobind( string $class ) : void {
		if ( !\class_exists( $class ) ) {
			$this->referror( 
				"Unable to autobind non-existent class {$class}" 
			);
		}
		
		$ref	= new \ReflectionClass( $class );
		foreach( $ref->getInterfaceNames() as $iface ) {
			$this->bind( $iface, $class );
		}
	}
	
	/**
	 *  Set single instance definition for a given dependency
	 *  
	 *  @param string	$id		Dependency name and/or type
	 *  @param mixed	$dep		Singleton class or callable definition
	 *  @example
	 *  $container->set( MyClass::class );
	 *  
	 *  $container->set( MyClass::class, MyClass::create( $c ) );
	 *  
	 *  $container->set( MyClass::class, function( Container $c ) {
	 *  	return MyClass::create( $c );
	 *  } );
	 *  
	 *  $container->set( MyClass::class, function( Container $c ) {
	 *  	return new MyClass( 
	 *  		logger	: $c->get( Logger::class ), 
	 *  		config	: $c->get( Config::class ),
	 *  		request	: $c->get( Request::class )
	 *  	);
	 *  });
	 */
	public function set( string $id, callable|object|string|null $dep = null ) : void {
		$this->defs[$id] = [
			'type'	=> 'singleton',
			'value'	=> $dep ?? $id
		];
	}
	
	/**
	 *  Set as factory definition (won't be stored in stack)
	 *  
	 *  @param string	$id		Dependency name and/or type
	 *  @param mixed	$dep		Factory dependency
	 *  @example 
	 *  $container->factory( MyFactory::class, function( Container $c ) { 
	 *  	return MyFactory::create( $c );
	 *  } );
	 *  
	 *  $container->factory( MyFactory::class, function( Container $c ) {
	 *  	return new MyFactory( 
	 *  		logger	: $c->get( Logger::class ), 
	 *  		config	: $c->get( Config::class ),
	 *  		request	: $c->get( Request::class )
	 *  	);
	 *  });
	 */
	public function factory( string $id, callable|string $dep ) : void {
		$this->defs[$id]	= [
			'type'	=> 'factory',
			'value'	=> $dep
		];
	}
	
	/**
	 *  Checks if current stack or definitions list contains a given id
	 * 
	 *  @param string	$id		Dependency name and/or type
	 *  @return bool
	 */
	public function has( string $id ) : bool {
		return \array_key_exists( $id, $this->stack ) || 
			\array_key_exists( $id, $this->defs );
	}
	
	/**
	 *  Gets a resolved dependency or already stacked item
	 *  
	 *  @param string	$id		Dependency name and/or type
	 *  @return mixed
	 */
	public function get( string $id ) : mixed {
		if ( \array_key_exists( $id, $this->stack ) ) {
			return $this->stack[$id];
		}
		
		// Populate definition
		if ( !\array_key_exists( $id, $this->defs ) ) {
			// Loading failed?
			if ( !\class_exists( $id ) ) {
				$this->referror( "No definition found for {$id}" );
			}
			
			$this->defs[$id] = [
				'type'	=> 'singleton',
				'value'	=> $id
			];
		}
		
		return $this->resolve( $id );
	}
	
	/**
	 *  Argument dependency resolution helper
	 *  
	 *  @param ReflectionNamedType	$ptype	Parameter type
	 *  @param ReflectionParameter	$param	Constructor parameter
	 *  @return mixed
	 */
	private function argdep( 
		\ReflectionNamedType	$ptype, 
		\ReflectionParameter	$param 
	) : mixed {
		$dep	= $ptype->getName();
		
		// Dependency is Container itself?
		if ( $dep === static::class ) {
			return $this;
		}
		
		// Try to get from existing functionality
		if ( $param->isDefaultValueAvailable() ) {
			return $this->has( $dep )
				? $this->get( $dep )
				: $param->getDefaultValue();
		}

		// Or apply null, if allowed 
		if ( $ptype->allowsNull() ) {
			return $this->has( $dep )
				? $this->get( $dep ) 
				: null;
		}
		
		// Fallback
		return $this->get( $dep );
	}
	
	/**
	 *  Instantiator parameter population
	 *  
	 *  @param ReflectionMethod	$method	Constructor or 'create()'
	 *  @return array
	 */
	private function populate( \ReflectionMethod $method ) : array {
		// Constructor arguments
		$args	= [];
		$params	= $method->getParameters();
		
		foreach ( $params as $param ) {
			$ptype = $param->getType();
			if ( !$ptype instanceof \ReflectionNamedType ) {
				$this->referror( 
					"Unsupported parameter type for {$method->getName()}" 
				);
			}
			
			// Try defaults for builtins
			if ( $ptype->isBuiltin() ) { 
				if ( $param->isDefaultValueAvailable() ) {
					$args[] = $param->getDefaultValue();
					continue;
				}
				
				// Well, I tried
				$this->referror(
					"Cannot autoload builtin parameter " . 
					"\${$param->getName()} in {$method}"
				);
			}
			
			$args[] = $this->argdep( $ptype, $param );
		}
		
		return $args;
	}
	
	/**
	 *  Instantiate class with required parameters, checking for Instance sublcass
	 *  
	 *  @param string	$class		Fully qualified class name
	 *  @return object|null
	 */
	private function autoload( string $class ) : object {
		$ref	= new \ReflectionClass( $class );
		if ( !$ref->isInstantiable() ) {
			$this->referror( "Unable to instantiate {$class}" );
		}
		
		// Static create() short circuit
		if ( 
			\is_subclass_of( $class, Instance::class ) && 
			\method_exists( $class, 'create' )
		) {
			$method	= new \ReflectionMethod( $class, 'create' );
			$args	= $this->populate( $method );
			// Pass on create arguments
			return $class::create( ...$args );
		}
		
		$cstor	= $ref->getConstructor();
		
		// No constructor = no arguments, return as-is
		if ( null === $cstor ) { return new $class(); }
		
		$args	= $this->populate( $cstor );
		return $ref->newInstanceArgs( $args );
	}
	
	/**
	 *  Resolve callable once based on id signature, optionally autoload
	 *  
	 *  @param string	$id		Definition signature
	 */
	private function resolve( string $id ) : mixed {
		if ( \array_key_exists( $id, $this->processing ) ) {
			$this->referror( "Circular reference {$id} found" );
		}
		
		$this->processing[$id]	= true;
		$def			= $this->defs[$id];
		$dtype			= $def['type'];
		$value			= $def['value'];
		
		$obj			= 
		match( true ) {
			\is_object( $value ) || \is_callable( $value ) 
						=> $value( $this ),
			
			\is_string( $value ) && \class_exists( $value )
						=> $this->autoload( $value ),
			
			default			=> null
		};
		
		if ( null === $obj ) {
			$this->referror( "Invalid definition for {$id}" );
		}
		
		unset( $this->processing[$id] );
		if ( 'singleton' === $dtype ) {
			$this->stack[$id]	= $obj;
		}
		
		return $obj; 
	}
}


/**
 *  @class General utilities
 */
final class Util {
	
	protected static array		$timezone_cache;
	
	protected static \DateTime	$now;
	
	/**
	 *  Check if a specific library or if PHP is the given version or above
	 *  
	 *  @param string	$spec		Minimum supported version
	 *  @param string	$lib		Optional library name, case sensitive
	 *  @return bool
	 */
	public static function lib_version( string $spec, ?string $lib = null ) : bool {
		static $ext;
		
		// Fix for 7.4.0 etc... appearing higher than 7.4
		$spec	= \rtrim( $spec, '.0' );
		
		$lib	??= '';
		
		// Empty library? Check PHP
		if ( empty( $lib ) ) {
			return 
			\version_compare( \rtrim( \PHP_VERSION, '.0' ), $spec, '>=' );
		}
		
		// Currently running extensions
		$ext	??= Environment::extensions();
		
		foreach ( $ext as $e ) {
			if ( \str_starts_with( $e, $lib ) ) {
				$lv = \phpversion( $e );
				
				// Error getting version?
				if ( false === $lv ) { return false; }
				
				return 
				\version_compare( \rtrim( $lv, '.0' ), $spec, '>=' );
			}
		}
		
		// Extension not found
		return false;
	}
	
	/**
	 *  Clear empty content of spaces
	 *  
	 *  @param array	$data		Input contents from the user
	 *  @return array
	 */
	public static function filter_empty( array $data ) : array {
		return \array_filter( \array_map( 'trim', $data ), 'strlen' );
	}
	
	/**
	 *  String to list helper
	 *  
	 *  @param string	$text		Input text to break into items
	 *  @param bool		$lower		Convert Mixed/Uppercase text to lowercase if true
	 *  @param string	$sep		String delimiter, defaults to comma
	 *  @return array
	 */
	public static function trimmed_list(
		string	$text, 
		bool	$lower	= false, 
		string	$sep	= ','
	) : array {
		$map = \array_map( 'trim', \explode( $sep, $text ) );
		return $lower ? \array_map( 'strtolower', $map ) : $map;
	}
	
	/**
	 *  Get formatted timestamp
	 *  
	 *  @param string	$format	Timestamp format
	 *  @return string
	 */
	public static function timestamp( string $format = 'Y-m-d H:i:s.u' ) : string {
		$dt = \DateTime::createFromFormat( 
			'U.u', \sprintf( '%.6F', \microtime( true ) ) 
		);
		return $dt ? $dt->format( $format ) : '';
	}
	
	/**
	 *  Attempt to detect text encoding
	 *  
	 *  @param string	$text		Searching block
	 *  @param array	$encodings	List of possible encodings
	 *  @return string
	 */
	public static function detect_encoding( string $text, array $encodings ) : string {
		foreach ( $encodings as $enc ) {
			if ( \mb_check_encoding( $text, $enc ) ) {
				return $enc;
			}
		}
		
		return \mb_detect_encoding( $text, \mb_detect_order(), true ) ?: 'ISO-8859-1';
	}
	
	/**
	 *  Attempt to convert text to UTF-8
	 *  
	 *  @param string	$text		Converting block
	 *  @return string
	 */
	public static function utf8( string $text, string $default = 'ISO-8859-1' ) : string {
		static $pool	= 
		[ 'UTF-8', 'ISO-8859-15', 'Windows-1252', 'Shift_JIS', 'EUC-JP', 
			'GB2312', 'GBK', 'Big5', 'ASCII', 'MacRoman', 'KOI8-R', 
			'UTF-16', 'UTF-32', 'ISO-8859-1' ];
		
		$enc		= static::detect_encoding( $text, $pool ) ?? $default;
		$out		= \mb_convert_encoding( $text, 'UTF-8', $enc );
		return ( false === $out ) ? '' : $out;
	}
	
	/**
	 *  Generate a unique, sortable timestamp based on set label
	 *  
	 *  @param string	$label		Stamp descriptor for categories etc...
	 *  @param bool		$use_stamp	Use timestamp prefix, if true
	 *  @return string
	 */
	public static function get_id( string $label, bool $use_stamp = true ) : string {
		$id	= ( string ) ( \getmypid() ?: \uniqid() );
		$stamp	= $use_stamp 
			? \sprintf( '%.6F', \microtime( true ) ) . '_'
			: '';
		
		return "{$stamp}{$label}_{$id}";
	}
		
	/**
	 *  Filter number within min and max range, inclusive
	 *  
	 *  @param mixed	$val		Given default value
	 *  @param int		$min		Minimum, returned if less than this
	 *  @param int		$max		Maximum, returned if greater than this
	 *  @return int
	 */
	public static function int_range( $val, int $min, int $max ) : int {
		$out = ( int ) $val;
		
		return ( $out > $max ) ? $max : ( ( $out < $min ) ? $min : $out );
	}
	
	/**
	 *  Generate a random string ID based on given random bytes
	 *  
	 *  @param int		$len		Size of random bytes
	 *  @param string	$prefix		Random ID prefix
	 *  @return string
	 */
	public static function gen_key( int $len = 16, ?string $prefix = null ) : string {
		$len	= static::int_range( $len, 1, 64 );
		$prefix ??= '';
		return $prefix . \bin2hex( \random_bytes( \intdiv( $len, 2 ) ) );
	}
	
	/**
	 *  Generate an alphanumeric string with 32 bytes of random data
	 *  
	 *  @return string
	 */
	public static function gen_alphanum() : string {
		return 
		\preg_replace( 
			'/[^[:alnum:]]/u', 
			'', 
			\base64_encode( \random_bytes( 32 ) ) 
		);
	}
	
	/**
	 *  Generate globally unique identifier
	 *  
	 *  @param string	$mode		UUID mode, defaults to v4
	 *  @return string
	 */
	public static function gen_uuid( ?string $mode = null ) : string {
		$mode	??= 'v4';
		
		if ( 0 === \strcasecmp( 'v4', $mode ) ) {
			$data	= \random_bytes( 16 );
			$data[6]= \chr( ( \ord( $data[6] ) & 0x0f ) | 0x40 );
			$data[8]= \chr( ( \ord( $data[8] ) & 0x3f ) | 0x80 );
			
			$out	= \str_split( \bin2hex( $data ), 4 );
		} else {
			$now	= ( int ) ( \microtime( true ) * 1000 );
			$sub	= ( int ) ( \hrtime()[1] / 1_000_000 );
			$stamp	= ( $now << 12 ) | ( $sub & 0x0FFF );
			
			$hex	= \str_pad( \dechex( $stamp ), 15, '0', \STR_PAD_LEFT );
			$hex[12]= '7';
			
			$data	= \random_bytes( 8 );
			$rdata	= \bin2hex( $data );
			$pfx	= \substr( $rdata, 0, 4 );
			$pfx[0]	= \dechex( ( \hexdec( $pfx[0] ) & 0x3 ) | 0x8 );
			
			$out	= \str_split( $hex . $pfx . \substr( $rdata, 4 ), 4 );
		}
		
		return \vsprintf( '%s-%s-%s-%s-%s', $out );
	}
	
	/**
	 *  Random UUID shortcut
	 *  
	 *  @return string
	 */
	public static function gen_guid() : string {
		return static::gen_uuid( 'v4' );
	}
	
	/**
	 *  Case insensitive array value search
	 *  
	 *  @param string	$value		Array value needle
	 *  @param array	$items		Searching haystack
	 *  @return bool
	 */
	public static function value_exists_ci( string $value, array $items ) : bool {
		if ( empty( $items ) ) { return false; }
		
		return \in_array( 
			\strtolower( $value ), 
			\array_map( 'strtolower', $items ) 
		);
	}
	
	/**
	 *  Case insensitive array key search
	 *  
	 *  @param string	$key		Array key needle
	 *  @param array	$items		Searching haystack
	 *  @return bool
	 */
	public static function key_exists_ci( string $key, array $items ) : bool {
		if ( empty( $items ) ) { return false; }
		return \array_key_exists( $key, \array_change_key_case( $items, \CASE_LOWER ) );
	}
	
	/**
	 *  Case insensitive array key search with value return
	 *  
	 *  @param string	$key		Array key needle
	 *  @param array	$items		Searching haystack
	 *  @return mixed
	 */
	public static function value_key_exists_ci( string $key, array $items ) : mixed {
		foreach ( $items as $k => $v ) {
			if ( 0 === \strcasecmp( $k, $key ) ) { return $v; }
		}
		return null;
	}
	
	/**
	 *  Safely encode array to JSON
	 *  
	 *  @param array	$data		Content to be encoded
	 *  @return string
	 */
	public static function json_uencode( array $data = [] ) : string {
		if ( empty( $data ) ) {  return ''; }
		
		$out = 
		\json_encode( 
			$data, 
			\JSON_HEX_TAG | \JSON_HEX_APOS | \JSON_HEX_QUOT | 
			\JSON_HEX_AMP | \JSON_UNESCAPED_UNICODE | 
			\JSON_PRETTY_PRINT 
		);
		return ( false === $out ) ? '' : $out;
	}
	
	/**
	 *  Safely decode JSON to array
	 *  
	 *  @param string|array	$data		Content to encode
	 *  @param int		$depth		Optional maximum encode depth
	 *  @return array
	 */
	public static function json_udecode( array|string $data, int $depth = 10 ) : array {
		if ( empty( $data ) ) { return []; }	
		if ( \is_array( $data ) ) { return $data; }
		
		// Since PHP 8.3+
		if ( !\json_validate( $data ) ) { return []; }
		
		$depth	= static::int_range( $depth, 1, 50 );
		$out	= 
		\json_decode( 
			static::utf8( $data ), true, $depth, 
			\JSON_BIGINT_AS_STRING
		);
		
		if ( \json_last_error() !== \JSON_ERROR_NONE ) { return []; }
		if ( empty( $out ) || false === $out ) { return []; }
		return $out;
	}
	
	/**
	 *  Ensure JSON content is valid
	 *  
	 *  @param array|string	$json		Raw field data
	 *  @param bool		$values		Return values only when true
	 *  @param int		$depth		Maximum decode depth, if parsing string
	 *  @return array
	 */
	public static function json_uarray( 
		array|string	$json,
		bool		$values	= false, 
		int		$depth	= 10 
	) : array {
		if ( \is_array( $json ) ) {
			return $values 
				? \array_values( $json ) 
				: $json;
		}
		
		$data	= static::json_udecode( $json, $depth );
		return $values ? \array_values( $data ) : $data;
	}
	
	/**
	 *  Recursively convert array keys to lowercase
	 *  
	 *  @param array	$items		Collection to format
	 *  @return array
	 */
	public static function array_normalize_keys( array $items ) : array {
		$normal	= [];
		foreach( $items as $key => $value ) {
			$lkey		= 
			\is_string( $key ) 
				? \strtolower( $key ) : $key;
			
			$normal[$lkey]	= 
			\is_array( $value ) && !\array_is_list( $value )
				? static::array_normalize_keys( $value ) 
				: $value;
		}
		return $normal;
	}
	
	/**
	 *  Recursively convert array values to lowercase
	 *  
	 *  @param array	$tree		Raw catalog to process
	 *  @return array
	 */
	public static function normalize_array( array $tree ) : array {
		$normal	= [];
		
		foreach ( $tree as $key => $value ) {
			$normal[$key] = 
			match( true ) {
				\is_array( $value )	=> static::normalize_array( $value ), 
				\is_string( $value )	=> \strtolower( $value ), 
				default			=> $value
			};
		}
		
		return $normal;
	}
	
	/**
	 *  Convert dot value keys to merged result
	 *  
	 *  @param array	$items		Raw map (parsed JSON)
	 *  @param string	$prefix		Dot prefix
	 *  @return array
	 */
	public static function flatten_keys( array $items, string $prefix = '' ) : array {
		$result = [];
		foreach ( $items as $key => $value ) {
			$full_key = $prefix ? "{$prefix}.{$key}" : $key;
			if ( \is_array( $value ) ) {
				$result = 
				\array_merge( 
					$result, 
					static::flatten_keys( $value, $full_key ) 
				);
			} else {
				$result[$full_key] = $value;
			}
		}
		return $result;
	}
	
	/**
	 *  Flatten a multi-dimensional array into a path map
	 *  
	 *  @link https://stackoverflow.com/a/2703121
	 *  
	 *  @param array	$items		Raw item map (parsed JSON)
	 *  @param string	$delim		Phrase separator in E.G. {lang:}
	 *  @return array
	 */ 
	public static function flatten_array(
		array		$items, 
		string		$delim	= ':'
	) : array {
		$it	= 
		new \RecursiveIteratorIterator( 
			new \RecursiveArrayIterator( $items )
		);
		
		$out	= [];
		foreach ( $it as $leaf ) {
			$path = '';
			foreach ( \range( 0, $it->getDepth() ) as $depth ) {
				$path .= 
				\sprintf( 
					"$delim%s", 
					$it->getSubIterator( $depth )->key() 
				);
			}
			$out[$path] = $leaf;
		}
		
		return $out;
	}
	
	/**
	 *  Term replacement helper
	 *  Flattens multidimensional array into {$prefix:group:label...} format
	 *  and replaces matching placeholders in content
	 *  
	 *  @param string	$prefix		Replacement prefix E.G. 'lang'
	 *  @param array	$data		Multidimensional array
	 *  @param string	$content	Placeholders to replace
	 *  @return string
	 */ 
	public static function prefix_replace(
		string		$prefix, 
		array		$data, 
		string		$content
	) : string {
		// Find placeholders with given prefix
		\preg_match_all( 
			'/\{' . $prefix . '(\:[\:a-z_]{1,100}+)\}/i', 
			$content, $m 
		);
		// Convert data to :group:label... format
		$terms	= static::flatten_array( $data );
		
		// Replacements list
		$rpl	= [];
		
		$c	= \count( $m );
		
		// Set {prefix:group:label... } replacements or empty string
		for ( $i = 0; $i < $c; $i++ ) {
			if ( !isset( $m[1] ) ) { continue; }
			if ( !isset( $m[1][$i] ) ) { continue; }
			
			$rpl['{' . $prefix . $m[1][$i] . '}']	= 
				$terms[$m[1][$i]] ?? '';
		}
		
		return \strtr( $content, $rpl );
	}
	
	/**
	 *  Match template {{placholder}} terms with array keys
	 *  
	 *  @param array	$vars		Context source data
	 *  @return array
	 */
	public static function placeholders( array $vars ) : array {
		if ( empty( $vars ) ) { return []; }
		
		$flat = static::flatten_array( $vars );
		return \array_combine(
			\array_map( fn( $key ) => '{{' . $key . '}}', \array_keys( $flat ) ),
			\array_map( fn( $val ) => \is_scalar( $val ) ? ( string ) $val : '', $flat )
		);
	}
	
	/**
	 *  Format a structured array into a URL query section
	 *  
	 *  @param array	$query		Presorted array
	 *  @return string
	 */
	public static function array_to_query( array $query ) : string {
		$parts = [];
		
		foreach ( $query as $key => $value ) {
			if ( '' === $key ) { continue; }
			
			foreach ( ( array ) $value as $v ) {
				$parts[] = 
				\urlencode( $key ) . '=' . \urlencode( $v ?? '' );
			}
		}
		
		return \implode( '&', $parts );
	}
	
	/**
	 *  Combine start, end ranges without overlap
	 *  
	 *  @param array	$ranges		Raw range sets
	 *  @return array
	 */
	public static function merge_ranges( array $ranges ) : array {
		if ( empty( $ranges ) ) { return []; }
		
		\usort( $ranges, fn( $a, $b ) => $a[0] <=> $b[0] );
		$merged	= [ $ranges[0] ];
		
		foreach ( \array_slice( $ranges, 1 ) as [ $start, $end ] ) {
			[ $last_start, $last_end ] = end( $merged );
			
			if ( $start <= $last_end + 1 ) {
				$last_index		= \array_key_last( $merged );
				$merged[ $last_index ]	= 
				[ $last_start, max( $last_end, $end ) ];
				
				continue;
			}
			
			$merged[] = [ $start, $end ];
		}
		
		return $merged;
	}
	
	/**
	 *  Check if given ranges have overlapping values
	 *  
	 *  @param array	$ranges		Raw range sets
	 *  @return bool
	 */
	public static function has_overlapping_ranges( array $ranges ) : bool {
		\usort( $ranges, fn( $a, $b ) => $a[0] <=> $b[0] );
		$rcount = count( $ranges );
		
		for ( $i = 1; $i < $rcount; $i++ ) {
			if ( $ranges[$i][0] < $ranges[$i - 1][1] ) { return true; }
		}
		
		return false;
	}
	
	/**
	 *  Accept field sorter by 'q=' priority
	 *  
	 *  @param string	$header		Server header label
	 *  @return array
	 */
	public static function accept_sort( string $header ) : array {
		$accept = \trim( $header );
		if ( $accept === '' ) { return []; }
		
		$parsed = [];
		foreach ( explode( ',', $accept ) as $part ) {
			[ $term, $params ] = 
			\array_pad( explode( ';', \trim( $part ), 2 ), 2, '' );
			
			if ( '' === $term ) { continue; }
			
			$quality	= 1.0;
			if ( \preg_match( '/q=([0-9.]+)/i', $params, $match ) ) {
				$quality = ( float ) $match[1];
			}
			
			$parsed[]	= [ 'term' => $term, 'q' => $quality ];
		}
		
		\usort( $parsed, fn( $a, $b ) => $b['q'] <=> $a['q'] );
		
		return \array_column( $parsed, 'term' );
	}
	
	/**
	 *  Value array filter application helper
	 *  
	 *  @param array	$lines		Extracted configuration lines
	 *  @param bool		$un		Unique values, if true
	 *  @param callable	$filter		Optional callable
	 *  @return array
	 */
	public static function lines( array $lines, bool $un = false, $filter = null ) : array {
		if ( $un ) { $lines = \array_unique( $lines ); }
		
		return ( !empty( $filter ) && \is_callable( $filter ) )
			? \array_map( $filter, $lines ) 
			: $lines;
	}
	
	/**
	 *  Cached timezone list helper
	 *  
	 *  @return array
	 */
	public static function timezone_list() : array {
		static::$timezone_cache ??= \timezone_identifiers_list();
		return static::$timezone_cache;
	}
	
	/**
	 *  Check if given timezone is valid
	 *  
	 *  @param string	$tz		Raw timezone
	 *  @return bool
	 */
	public static function timezone_valid( string $tz ) : bool {
		return \in_array( $tz, static::timezone_list(), true );
	}
	
	/**
	 *  Check if given date is in the future
	 *  
	 *  @param DateTime	$start		Sent stamp
	 *  @return bool
	 */
	public static function date_is_future( \DateTime $start ) : bool {
		static::$now	??= new \DateTime();
		return $start > static::$now;
	}
	
	/**
	 *  Format request date format to archive limit range
	 *  
	 *  @param array	$params		Raw URL param
	 *  @param bool		$limit_now	Limit to current date, if true
	 *  @return array
	 */
	public static function date_range( array $params, bool $limit_now = false ) : array {
		static::$now	??= new \DateTime();
		
		$year		= $params['year']	?? null;
		$month		= $params['month']	?? null;
		$day		= $params['day']	?? null;
		$page		= ( int ) ( $params['page'] ?? 1 );
		
		if ( null === $year ) { return []; }
		
		if ( !\ctype_digit( ( string ) $year ) || $year < 1 ) {
			return [];
		}
		
		if ( null !== $month && ( $month < 1 || $month > 12 ) ) {
			return [];
		}
		
		if ( null !== $day ) {
			if ( null === $month || null === $year ) { return []; }
			if ( !\checkdate( ( int ) $month, ( int ) $day, ( int ) $year ) ) {
				return [];
			}
		}
		
		$start	= 
		match( true ) {
			( $year && $month && $day )	=> 
			new \DateTime( "{$year}-{$month}-{$day} 00:00:00" ),
				
			( $year && $month )		=>
			new \DateTime( "{$year}-{$month}-01 00:00:00" ),
			
			default				=> 
			new \DateTime( "{$year}-01-01 00:00:00" )
		};
		
		$limit	= 
		match( true ) {
			( $year && $month && $day )	=> 
			( clone $start )->modify( '+1 day' ),
			
			( $year && $month )		=>
			( clone $start )->modify( '+1 month' ),
			
			default				=> 
			( clone $start )->modify( '+1 year' )
		};
		
		$end	= ( $limit_now && $limit > static::$now ) ? static::$now : $limit;
		return [ $start, $end, $page ];
	}
	
	/**
	 *  Convert timestamp to int if it's not in integer format
	 *  
	 *  @param mixed	$stamp		Raw text stamp
	 *  @return int
	 */
	public static function time_string_int( $stamp = null ) : ?int {
		if ( empty( $stamp ) ) { return null; }
		
		if ( \is_numeric( $stamp ) ) { return ( int ) $stamp; }
		
		$st = \ltrim( \preg_replace( '/[^0-9\/]+/', '', $stamp ), '/' );
		return \strtotime( empty( $st ) ? 'now' : $st );
	}
	
	/**
	 *  UTC timestamp
	 *  
	 *  @param mixed	$stamp		Plain timestamp or null to generate new
	 *  @return string
	 */
	public static function utc( $stamp = null ) : string {
		return 
		\gmdate( 'Y-m-d\TH:i:s', static::time_string_int( $stamp ?? 'now' ) );
	}
	
	/**
	 *  Feed timestamp
	 *  
	 *  @param mixed	$stamp		Optional timestamp, defaults to 'now'
	 *  @return string
	 */
	public static function rfc_date( $stamp = null ) : string {
		return 
		\gmdate( 'D, d M Y H:i:s O', static::time_string_int( $stamp ?? 'now' ) );
	}
	
	/**
	 *  File modified timestamp
	 *  
	 *  @param mixed	$stamp		Optional timestamp, defaults to 'now'
	 *  @return string
	 */
	function rfc_file_date( $stamp = null ) : string {
		return 
		\gmdate( 'D, d M Y H:i:s T', static::time_string_int( $stamp ?? 'now' ) );
	}
}


/**
 *  @class Text utilities
 */
final class Text {
	
	/**
	 *  Get a list of tokens separated by spaces
	 *  
	 *  @param string	$value		Raw text containing repeated words
	 *  @return array
	 */
	public static function unique_terms( string $value ) : array {
		return \array_unique( 
			\preg_split( 
				pattern	: '/[[:space:]]+/', 
				subject	: \trim( $value ), 
				flags	: \PREG_SPLIT_NO_EMPTY 
			)
		);
	}
	
	/**
	 *  Length of given string
	 *  
	 *  @param string	$text		Raw input
	 *  @return int
	 */
	public static function size( string $text ) : int {
		return \mb_strlen( $text, '8bit' );
	}

	/**
	 *  Convert to unicode lowercase
	 *  
	 *  @param string	$text		Raw mixed/uppercase text
	 *  @return string
	 */
	public static function lowercase( string $text ) : string {
		return \mb_convert_case( $text, \MB_CASE_LOWER, 'UTF-8' );
	}
	
	/**
	 *  Limit string size
	 *  
	 *  @param string	$text		Raw input
	 *  @param int		$start		Beginning index
	 *  @param int		$size		Maximum string length
	 *  @return string
	 */
	public static function truncate( string $text, int $start, int $size ) {
		if ( static::size( $text ) <= $size ) { return $text; }
		
		return \mb_substr( $text, $start, $size, '8bit' );
	}
	
	/**
	 *  Limit a string without cutting off words
	 *  
	 *  @param string	$val		Text to cut down
	 *  @param int		$max		Content length (defaults to 100)
	 *  @return string
	 */
	public static function strim(
		string		$val, 
		int		$max		= 100
	) : string {
		$val	= \trim( $val );
		$len	= static::size( $val );
		
		if ( $len <= $max ) { return $val; }
		
		$out	= '';
		$words	= 
		\preg_split( 
			pattern	: '/([\.\s]+)/', 
			subject	: $val, 
			limit	: -1, 
			flags	: \PREG_SPLIT_OFFSET_CAPTURE | \PREG_SPLIT_DELIM_CAPTURE 
		);
		
		// No words?
		if ( false === $words ) {
			$out	= \preg_replace( '/[[:space:]]+/', ' ', $val );
			return static::truncate( $out, 0, $max );
		}
		
		for ( $i = 0; $i < \count( $words ); $i++ ) {
			$w	= $words[$i];
			// Add if this word's length is less than length
			if ( $w[1] <= $max ) { $out .= $w[0]; }
		}
		
		$out	= \preg_replace( "/\r?\n/", '', $out );
		
		// If there's too much overlap
		if ( static::size( $out ) > $max + 10 ) {
			$out = static::truncate( $out, 0, $max );
		}
		
		return $out;
	}
	
	/** 
	 *  Remove empty lines from the beginning and end of a list of lines
	 *  
	 *  @param array	$lines		Content lines
	 *  @param bool		$no_empty	Remove internally empty lines
	 *  @return array
	 */
	public static function trim_lines( array $lines, bool $no_empty = false ) : array {
		if ( empty( $lines ) ) { return []; }
		
		$lines = \array_map( static function( $val ) {
			return \is_array( $val ) ? '' : \strval( $val );
		}, $lines );
		
		if ( $no_empty ) {
			return \array_filter( $lines, static function( $val ) {
				return '' !== \trim( $val );
			} );
		}
		
		// Remove empty lines from beginning of list
		while( '' === \trim( \current( $lines ) ) ) {
			\array_shift( $lines );
		}
		
		if ( empty( $lines ) ) { return []; }
		
		// Empty lines from end of list
		while ( '' === \trim( \end( $lines ) ) ) {
			\array_pop( $lines );
		}
		
		\reset( $lines );
		return $lines;
	}
	
	/**
	 *  Convert all convertable elements in an array to string
	 *  
	 *  @param array	$items		Raw items list
	 *  @return array
	 */
	public static function string_array_values( array $items ) : array {
		$items	= 
		\array_filter( $items, static function( $val ) { 
			return ( !\is_array( $val ) && !\is_object( $val ) ) || (
				\is_object( $val ) && \method_exists( $val, '__toString' )
			);
		} );
		
		return \array_map( 'strval', $items );
	}
	
	/**
	 *  Lowercase all values in an array
	 *  
	 *  @param array	$items		Already string converted items list
	 *  @return array
	 */
	public static function lower_array_values( array $items  ) : array {
		return \array_map( [ self::class, 'lowercase' ], $items );
	}
	
	/**
	 *  Try to detect if a string contains ASCII-only text
	 *  
	 *  @param string	$text		Text to test
	 *  @return bool
	 */
	public static function is_ascii( string $text ) : bool {
		return \mb_check_encoding( $text, 'ASCII' );
	}
	
	/**
	 *  Check if a string contains a fragment
	 *  
	 *  @param string|array	$source		Original text
	 *  @param string	$term		Search term
	 *  @param bool		$ci		Case insensitive if true (default)
	 */
	public static function has( 
		string|array	$source, 
		string		$term, 
		bool		$ci	= true 
	) : bool {
		if ( \is_array( $source ) ) {
			if ( empty( $source ) ) { return false; }
			
			$source = static::string_array_values( $source );
			return $ci 
				? \in_array( 
					static::lowercase( $term ), 
					static::lower_array_values( $source )
				)
				: \in_array( $term, $source );
		}
		
		return $ci 
			? \str_contains( 
				static::lowercase( $source ), 
				static::lowercase( $term ) 
			)
			: \str_contains( $source, $term );
	}
	
	/**
	 *  Check if string starts with a fragment
	 *  
	 *  @param string	$find		Needle to search
	 *  @param array	$collection	Haystack to search partials for
	 *  @param bool		$ci		Case insensitive if true (default)
	 *  @return bool
	 */
	public static function starts_with( 
		string	$find, 
		array	$collection, 
		bool	$ci		= true 
	) : bool {
		$collection	= static::string_array_values( $collection );
		if ( $ci ) {
			$find		= static::lowercase( $find );
			$collection	= static::lower_array_values( $collection );
		}
		
		foreach ( $collection as $c ) {
			if ( \str_starts_with( $find, $c ) ) {
				return true;
			}
		}
		return false;
	}
	
	/**
	 *  Search string for a fragment in an array
	 *  
	 *  @param string	$find		Needle to search
	 *  @param array	$collection	Haystack to search contained string
	 *  @return bool
	 */
	public static function needle_search( string $find, array $collection ) : bool {
		foreach ( $collection as $c ) {
			if ( static::has( $find, $c ) ) { return true; }
		}
		return false;
	}
	
	/**
	 *  Split a block of text into an array of lines
	 *  
	 *  @param string	$text		Raw text to split into lines
	 *  @param int		$lim		Max line limit, defaults to unlimited
	 *  @param bool		$tr		Also trim lines if true
	 *  @return array
	 */
	public static function split_lines( 
		string	$text, 
		int	$lim	= -1,
		bool	$tr	= true 
	) : array {
		$text	= \trim( $text );
		$lines	= 
		\preg_split( 
			pattern	: $tr ? '/\s*\R\s*/' : '/\R/', 
			subject	: $text, 
			limit	: $lim, 
			flags	: \PREG_SPLIT_NO_EMPTY 
		);
		
		return ( false === $lines ) ? [ $text ] : $lines;
	}
	
	/**
	 *  Path prefix slash (/) helper
	 *  @param string	$path		Folder or directory
	 *  @param bool		$suffix		Add to end, if true
	 *  @return string
	 */
	public static function slash_path( string $path, bool $suffix = false ) : string {
		return $suffix 
			? \rtrim( $path, '/\\' ) . '/' 
			: '/'. \ltrim( $path, '/\\' );
	}
}


/**
 *  @class Sanitizing and filtering
 */
final class Sanitize {
	
	/**
	 *  Strip unusable characters from raw text/html and conform to UTF-8
	 *  
	 *  @param string	$html		Raw content body to be cleaned
	 *  @param bool		$entities	Convert to HTML entities
	 *  @return string
	 */
	public static function filter( 
		string		$html, 
		bool		$entities	= false 
	) : string {
		static $filters	= [
			
			// Remove control chars except linebreaks/tabs etc...
			'/[\x00-\x08\x0B\x0C\x0E-\x1F\x80-\x9F]/u',
			
			// Non-characters
			'/[\x{fdd0}-\x{fdef}]/u',
			'/[\x{FFFE}-\x{FFFF}]/u',
			'/[\x{1FFFE}-\x{1FFFF}]/u',
			
			// UTF unassigned, formatting, and half surrogate pairs
			'/[\p{Cs}\p{Cf}\p{Cn}]/u',
			
			// Invalid UTF-8 byte sequences
			'/[\xC0-\xC1]|\xF5-\xFF/u',
			
			// Overlong 2, 3, and 4-byte sequences
			'/[\xC2-\xDF](?![\x80-\xBF])/u',
			'/[\xE0-\xEF](?![\x80-\xBF]{2})/u',
			'/[\xF0-\xF4](?![\x80-\xBF]{3})/u'
		];
		$html		= Util::utf8( \trim( $html ) );	// Convert to UTF-8
		$html		= \preg_replace( $filters, '', $html );
		
		// Convert Unicode character entities?
		return $entities 
			? \htmlentities( \trim( $html ), \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8' )
			: \trim( $html );
	}
	
	/**
	 *  HTML safe character entities in UTF-8
	 *  
	 *  @param string	$text		Raw text to turn to HTML entities
	 *  @param bool		$quotes		Convert quotes (defaults to true)
	 *  @param bool		$spaces		Convert spaces to "&nbsp;*" (defaults to true)
	 *  @param bool		$html		HTML Block
	 *  @return string
	 */
	public static function escape_text(
		string		$text, 
		bool		$quotes		= false, 
		bool		$spaces		= true,
		bool		$html		= true 
	) : string {
		$qflag	= $quotes ? \ENT_QUOTES : \ENT_NOQUOTES;
		$hflag	= $html ? \ENT_HTML5 : 0;
		$text	= static::filter( $text );
		$depth	= 0;
		$max_d	= 100;
		
		do {
			$depth++;
			if ( $depth > $max_d ) { return ''; }
			
			$decoded	= \htmlspecialchars_decode( $text, $qflag );
			$changed	= ( 0 !== \strcmp( $decoded, $text ) );
			$text		= $decoded;
		} while ( $changed );
		
		$text	= static::filter( $text );
		$flags	= $qflag | $hflag | \ENT_SUBSTITUTE;
		$text	= \htmlspecialchars( $text, $flags, 'UTF-8' );
		
		return ( $spaces ) ? \strtr( $text, [ 
				' ' => '&nbsp;',
				'	' => '&nbsp;&nbsp;&nbsp;&nbsp;'
			] ) : $text;
	}
	
	/**
	 *  Prevent directory traversal within URL segments
	 *  
	 *  @param string	$path		Folder or URI path
	 *  @return string
	 */
	public static function path_traversal( string $path ) : string {
		$path		= \preg_replace( '/\\\\/', '/', $path );
		
		// Path starts with slash? Keep it
		$pre		= \str_starts_with( $path, '/' ) ? '/' : '';
		
		$segments	= 
		\array_filter( 
			\explode( '/', $path ),
			static function( $seg ) {
				$seg = \trim( $seg );
				return 
					!\str_starts_with( $seg, '..' )	&& 
					!\str_ends_with( $seg, '..' );
			}
		);
		
		return $pre . \trim( \implode( '/', $segments ), '/' );
	}
	
	/**
	 *  User input and environment data filtering helper
	 *  
	 *  @param string	$source		Data source type, defaults to 'get'
	 *  @param array	$filter		Input processing filters
	 *  @return array
	 */
	public static function input_array( string $source, array $filter ) : array {
		$dtype	= 
		match( \strtolower( $source ) ) {
			'post'			=> \INPUT_POST,
			'cookie'		=> \INPUT_COOKIE,
			'server'		=> \INPUT_SERVER,
			'env', 'environment'	=> \INPUT_ENV,
			
			default			=> \INPUT_GET
		};
		
		return \filter_input_array( $dtype, $filter, true ) ?: [];
	}
	
	/**
	 *  Attempt to filter host name
	 *  
	 *  @param string	$txt		Raw host definition
	 *  @return string
	 */
	public static function host( string $txt ) : string {
		$txt = Text::lowercase( \trim( $txt, " \t\n\r\0\x0B.\\" ) );
		if ( 
			!\str_starts_with( $txt, 'http://' )	&& 
			!\str_starts_with( $txt, 'https://' )
		) { $txt = 'http://' . $txt; }
		
		return \parse_url( $txt, \PHP_URL_HOST ) ?? '';
	}
	
	/**
	 *  Attempt to stop URI/URL injection
	 *  
	 *  @param string	$text		Raw text input
	 *  @return string
	 */
	public static function strip_xss( string $text ) : string {
		static $patterns	= [
			'/expression\s*\(.*?\)/i',			// Probably not needed
			'/(\\~\/|\.\.|\\\\|\-\-)/sm',			// Directory traversal
			'/(<(s(?:cript|tyle)).*?)/ism',			// Injection
			'/(document\s*\.|window\s*\.)/i',		// Events and scripts
			'/\beval\s*\(/i',
			'/url\(\s*(?:javascript|jscript|livescript|vbscript|data)\s*[:&colon;][^\)]*\)/i'
		];
		
		$text	= \preg_replace( '/\/\*.*?\*\//s', '', $text );	// Comments
		$text	= \trim( $text, "'\"" );
		do {
			$original = $text;
			foreach ( $patterns as $rx ) {
				$text = \preg_replace( $rx, '',  $text );
			}
		} while ( 0 !== \strcasecmp( $text, $original ) );
		
		return \trim( $text, "'\"" );
	}
	
	/**
	 *  Cleaned URI with parsed path components
	 *  
	 *  @param string	$raw		Raw URI from source
	 *  @param string	$base		Prefix if required
	 *  @return string
	 */
	public static function uri( string $raw, ?string $base = null ) : string|null {
		$path	= \preg_replace( '/\\\\/', '/', $raw ) ;
		$check	= \trim( \parse_url( $path, \PHP_URL_PATH ) ?? '', '/' );
		$depth	= 0;
		$max_d	= 10;
		
		// Normalize
		do {
			$depth++;
			if ( $depth > $max_d ) { return null; }
			
			$decoded	= static::filter( \rawurldecode( $check ) );	// Invalid chars
			$decoded	= \preg_replace( '#/{2,}#', '/', $decoded );	// Collapse
			
			$changed	= ( $decoded !== $check );
			$check		= $decoded;
		} while( $changed );
		
		// Prepend if original started with slash
		if ( \str_starts_with( $path, '/' ) ) { $check = '/' . $check; }
		
		// Remaining duplicate slashes
		$check	= \preg_replace( '#/{2,}#', '/', $check );
		
		// Prevent directory traversal
		$final	= static::path_traversal( $check );
		if ( null === $final ) { return null; }
		
		return ( null !== $base && !\str_starts_with( $final, $base ) ) 
			? null
			: $final;
	}
	
	/**
	 *  Attempt to filter URL
	 *  This is not a 100% foolproof method, but it's better than nothing
	 *  
	 *  @param string	$text		Raw URL attribute value
	 *  @param bool		$xss		Filter XSS possibilities
	 *  @return string
	 */
	public static function url( string $text, bool $xss = true ) : string {
		$text = \trim( $text );
		
		// Nothing to clean
		if ( '' === $text ) { return ''; }
		
		if ( $xss ) {
			$text = static::strip_xss( $text );
		}
		
		// Absolute paths?
		if ( \preg_match( '~^[a-z][a-z0-9+\-.]*://~i', $text ) ) {
			// Default filter
			return ( !\filter_var( $text, \FILTER_VALIDATE_URL ) ) 
				? ''
				: static::escape_text( $text, false, false );
		}
		
		$path	= static::uri( $text ) ?? '';
		return ( null === $path || '' === $path )
			? '' 
			: static::escape_text( $path, false, false );
	}
	
	/**
	 *  Attempt to decode encoded URLs
	 *  
	 *  @param string	$url		Raw URL string
	 *  @param int		$limit		Decoding depth limit
	 *  @return mixed
	 */
	public static function surldecode( string $url, int $limit = 10 ) : ?string {
		$url	= \trim( $url );
		if ( '' === $url ) { return ''; }
		
		$prev		= '';
		$current	= $url;
		$depth		= 0;
		
		while ( $current !== $prev ) {
			if ( $depth > $limit ) { return null; }
			
			$prev		= $current;
			$current	= \urldecode( $prev );
			$depth++;
		}
		
		return $current;
	}
	
	/**
	 *  Filter and optionally parse query into usable segments
	 *  
	 *  @param bool		$parsed		Process into sanitized array
	 *  @param bool		$lower_keys	Make array keys lowercase, if true
	 *  @return mixed
	 */
	public static function query( 
		bool	$parsed		= true, 
		bool	$lower_keys	= false 
	) : string|array {
		static $query;
		static $result;
		static $result_lower;
		
		$query	??= $_SERVER['QUERY_STRING'] ?? '';
		
		if ( isset( $result ) && isset( $result_lower ) ) {
			return $parsed 
				? ( $lower_keys ? $result_lower : $result )
				: $query;
		}
		
		$result	= [];
		$pairs	= \explode( '&', $query );
		foreach ( $pairs as $pair ) {
			if ( '' === $pair ) { continue; }
			
			[ $key, $value ] = 
			\array_map( 
				'Sanitize::surldecode', 
				\explode( '=', $pair, 2 ) + [ 1 => '' ] 
			);
			
			if ( '' === $key || null === $key ) { continue; }
			
			// Preserve duplicates
			if ( isset( $result[$key] ) ) {
				if ( \is_array( $result[$key] ) ) {
					$result[$key][] = $value;
				} else {
					$result[$key] = [ $result[$key], $value ];
				}
			} else {
				$result[$key] = $value;
			}
		}
		
		$result_lower = \array_change_key_case( $result, \CASE_LOWER );
		return $lower_keys ? $result_lower : $result;
	}
	
	/**
	 *  Check if given file name is reserved
	 *  
	 *  @param string	$name		Raw filename
	 *  @return bool
	 */
	public static function is_reserved_name( string $name ) : bool {
		static $reserved = [
			'con', 'prn', 'aux', 'nul',
			'com1','com2','com3','com4','com5','com6','com7','com8','com9',
			'lpt1','lpt2','lpt3','lpt4','lpt5','lpt6','lpt7','lpt8','lpt9'
		];
		
		$base	= \trim( Text::lowercase( \pathinfo( $name, \PATHINFO_FILENAME ) ) );
		return '' !== $base && \in_array( $base, $reserved );
	}
	
	/**
	 *  Clean filename to safe format
	 *  
	 *  @param string	$name		Raw filename
	 *  @return string|null
	 */
	public static function sfilename( string $name ) : string|null {
		$name	= static::filter( $name ); 
		
		$name	= \preg_replace( '/[\/\\\?\*\:\|"<>\x00-\x1F]/u', '_', $name );
		$name	= \preg_replace( '/\_+/', '_', $name );
		$name	= \preg_replace( '/[[:space:]]+/', ' ', $name );
		$name	= \trim( $name, ". \t\n\r\0\x0B" );
		
		if ( '' === $name ) { return null; }
		
		if ( static::is_reserved_name( $name ) ) {
			$ext	= \pathinfo( $name, \PATHINFO_EXTENSION );
			$base	= \pathinfo( $name, \PATHINFO_FILENAME );
			$name	= $base . '_' . ( $ext ? '.' . $ext : '' );
		}
		
		return $name;
	}
	
	/**
	 *  String basic password filtering (avoid removing special chars)
	 *  
	 *  @param string	$password	Raw sent password
	 *  @return string
	 */
	public static function password( string $password ) : string {
		return Util::utf8( \trim( $password ) );
	}
	
	/**
	 *  Basic directory path filter
	 *  
	 *  @param string	$base_dir	Root directory
	 *  @param string	$filename	Raw file name
	 *  @param int		$max		Maximum file path with root included
	 *  @return bool
	 */
	public static function is_valid_path( 
		string	$base_dir, 
		string	$filename, 
		int	$max		= 255 
	) : bool {
		$full_path	= $base_dir . \DIRECTORY_SEPARATOR . $filename;
		return \strlen( $full_path ) <= $max;
	}
	
	/**
	 *  Normalize file opening modes
	 *  
	 *  @param string	$mode		File open mode
	 *  @return mixed
	 */
	public static function normalize_fmode( string $mode ) : ?string  {
		if ( !\preg_match( '/^(r|w|a|x|c)(\+)?([bt]{0,2})$/i', $mode, $m ) ) {
			return null;
		}
		
		$flags	= \array_unique( \str_split( $m[3] ?? '' ) );
		\sort( $flags );
		return $m[1] . ( $m[2] ?? '' ) . \implode( '', $flags );
	}
	
	/**
	 *  Convert all spaces to single character
	 *  
	 *  @param string	$text		Raw text containting mixed space types
	 *  @param string	$rpl		Replacement space, defaults to ' '
	 *  @param bool		$br		Preserve line breaks
	 *  @return string
	 */
	public static function spaces( 
		string	$text, 
		string	$rpl	= ' ', 
		bool	$br	= false 
	) : string {
		return $br 
			? \preg_replace( '/[ \t\v\f]+/', $rpl, static::filter( $text ) )
			: \preg_replace( '/[[:space:]]+/', $rpl, static::filter( $text ) );
	}
	
	/**
	 *  Clean a directory or folder name
	 *  
	 *  @param string	$text		Viable folder name
	 */
	public static function sdir( string $text ) : bool {
		return ( bool ) \preg_match( '/^[A-Za-z0-9_-]+$/', $text );
	}
	
	/**
	 *  Filter slug to appropriate format
	 *  
	 *  @param string	$text		Raw slug or title
	 *  @param string	$prefix		Slug prefix if sanitizing failed
	 *  @return string
	 */
	public static function slug( string $text, string $prefix = 'node-' ) : string {
		$text	= \preg_replace( '/[^\pL\pN]+/u', '-', static::filter( $text ) );
		$text	= \preg_replace( '/-+/', '-', $text );
		$text	= \mb_strtolower( $text, 'UTF-8' );
		$text	= \trim( $text, '-' );
		
		return empty( $text ) ? Util::gen_key( 16, $prefix ) : $text;
	}
	
	/**
	 *  Make text completely bland by stripping punctuation, 
	 *  spaces and diacritics (for further processing)
	 *  
	 *  @param string	$text		Raw input text
	 *  @param bool		$nospecial	Remove special characters if true
	 *  @return string
	 */
	public static function bland( string $text, bool $nospecial = false ) : string {
		$text = \strip_tags( static::spaces( $text ) );

		return $nospecial 
			? \preg_replace( '/[^\p{L}\p{N}\-\s_]+/', '', \trim( $text ) ) 
			: \trim( $text );
	}
	
	/**
	 *  Normalize unicode characters
	 *  
	 *  This depends on the Intl extension (usually comes with PHP), 
	 *  but needs to be enabled in php.ini
	 *  @link https://www.php.net/manual/en/intl.installation.php
	 *  
	 *  @param string	$text		Raw string
	 *  @return string 
	 */
	public static function normalize( string $text ) : string {
		$text = static::bland( $text );
		if ( Environment::missing( 'normalizer_normalize' ) ) { return $text; }
		
		$normal = \normalizer_normalize( $text, \Normalizer::FORM_C );
		
		return ( false === $normal ) ? $text : $normal;
	}
	
	/**
	 *  Filter XML string
	 *  
	 *  @param string	$text		Raw block
	 *  @return string
	 */
	public static function xml( string $text ) : string {
		$text	= static::filter( $text );
		if ( '' === $text ) { return ''; }
		
		return 
		\htmlspecialchars( 
			string		: $text, 
			flags		: ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 
			encoding	: 'UTF-8' 
		);
	}
	
	public static function text( string $text ) : string {
		return static::strip_xss( \strip_tags( static::filter( $text ) ) );
	}
	
	public static function sint( string $text ) : int {
		return ( int ) static::text( $text );
	}
	
	public static function sbool( string $text ) : bool {
		return ( bool ) static::text( $text );
	}
	
	public static function cast_to_string( mixed $value ) : string {
		if ( \is_object( $value ) ) {
			if ( \method_exists( $value, '__toString' ) ) {
				return ( string ) $value;
			}
			return '';
		}
		return \is_array( $value ) ? '' : ( string ) $value;
	}
	
	public static function cast_to_int( mixed $value ) : int {
		return ( int ) static::cast_to_string( $value );
	}
	
	/**
	 *  Simple email address filter helper
	 *  
	 *  @param string	$email		Raw email (currently doesn't support Unicode domains)
	 *  @return string
	 */
	public static function semail( string $email ) : string {
		return \filter_var( $email, \FILTER_VALIDATE_EMAIL ) 
			? $email : '';
	}
	
	/**
	 *  Prepend given prefix to URLs starting with '/'
	 *  
	 *  @param string	$url		Raw URL path
	 *  @param string	$prefix		Prefix to prepend if $url starts with '/'
	 *  @return string
	 */
	public static function prepend_path( string $url, string $prefix ) : string {
		$v	= \trim( $url, '"\'' );
		return \preg_match( '/^\//', $v ) 
			? static::url( $prefix . $v ) 
			: static::url( $v );
	}
	
	/**
	 *  Check if the requested path has a whitelisted extension
	 *  
	 *  @param string	$path		Requested URI
	 *  @param array	$groups		Configuration groups
	 *  @param string	$name		Specific type I.E. "images"
	 *  @return bool
	 */
	public static function is_safe_ext( 
		string	$path, 
		array	$groups, 
		?string	$name	= null 
	) : bool {
		static $safe	= [];
		static $checked	= [];
		$key		= $name . $path;
		$name		??= 'all';
		
		if ( isset( $checked[$key] ) ) { return $checked[$key]; }
		$safe[$name]	??= $groups;
		
		$ext		= 
		\pathinfo( $path, \PATHINFO_EXTENSION ) ?? '';
		
		$checked[$key] = Util::value_exists_ci( $ext, $safe[$name] );
		
		return $checked[$key];
	}
	
	public static function sizes( string $sizes ) : string {
		static $rx_media	= 
		'/^\(\s*(max|min)-width:\s*\d+(px|em|rem|%)\s*\)\s*\d+(vw|px)$/';
		static $rx_size		= '/^\d+(vw|px)$/';
		
		$entries	= \explode( ',', $sizes );
		$clean		= [];
		
		foreach ( $entries as $entry ) {
			$entry = \trim( $entry );
			
			// Validate media condition
			if ( \preg_match( $rx_media, $entry ) ) {
				$clean[] = $entry;
				
				// Validate simple size-only values (E.G. '100vw')
			} elseif ( \preg_match( $rx_size, $entry ) ) {
				$clean[] = $entry;
			}
		}
		
		return \implode( ', ', $clean );
	}

	public static function srcset( string $srcset ) : string {
		static $rx_fsize= '/^\d+(w|x)$/';
		static $rx_file	= 
		'/^\/[a-zA-Z0-9_\-\/]+\.(png|jpg|jpeg|gif|bmp|tif|tiff)$/';
		
		$entries	= \explode( ',', $srcset );
		$clean		= [];
		
		foreach ( $entries as $entry ) {
			// Splits URL and size descriptor
			$entry		= \trim( \preg_replace( '/\s+/', ' ', $entry ) );
			[ $url, $desc ]	= \preg_split( '/\s+/', $entry, 2 ) + [ '', '' ];
			$desc		= \trim( $desc ?? '' );
			$valid		= 
				// Absolute URLs
				( false !== \filter_var( $url, \FILTER_VALIDATE_URL ) ) || 
				
				// Relative paths limited to simple characters
				( 1 === \preg_match( $rx_file, $url ) );
			
			// Skip invalid URL
			if ( !$valid ) { continue; }
			
			// Validate size descriptor
			$desc		= \preg_match( $rx_fsize, $desc ) ? $desc : '';
			
			// Store sanitized entry
			$url		= static::uri( $url ) ?: '';
			$clean[]	= \trim( "{$url} {$desc}" );
		}
		
		return \implode( ', ', $clean );
	}
	
	public static function css_url( string $value ) : string {
		if ( !\preg_match( '/url\(\s*([^\)]+)\s*\)/i', $value, $m ) ) {
			return '';
		}
		
		$clean	= static::url( \trim( $m[1], "'\"" ) );
		return ( '' === $clean ) ? '' : "url('{$clean}')";
	}
	
	public static function style( string $text, ?array $allowed = null ) : string {
		static	$css	= '/^[a-z0-9\s\(\)\#\.,%\-\[\]!:;\/]+$/i';
		static	$urls	= [
			'background', 'background-image', 
			'list-style', 'list-style-image'
		];
		static	$default = [ 
			'color', 'background-color', 'font-size', 'font-weight',
			'text-align', 'border', 'margin','padding', 'display'
		];
		
		// Fallback set
		$allowed	??= $default;
		
		// Problematic patterns
		$text		= static::strip_xss( $text );
		
		// Split styles into individual rules
		$rules		= 
		\array_filter( \array_map( 'trim', \explode( ';', $text ) ) );
		
		$sanitized	= [];
		
		// Evaluate each property and value
		foreach ( $rules as $rule ) {
			[ $property, $value ]	= 
			\array_map( 'trim', \explode( ':', $rule, 2 ) + [ '', '' ] );
			
			// Empty, not in whitelist, or questionable? Skip property
			if ( 
				'' === $property			|| 
				'' === $value				|| 
				!\in_array( $property, $allowed, true )	|| 
				!\preg_match( $css, $value )	
			) { continue; }
				
			// Is a URL and whitelisted?
			if ( false !== \stripos( $value, 'url(' ) ) {
				if ( !\in_array( $property, $urls, true ) ) { continue; }
			
				$value = static::css_url( $value );
				if ( '' === $value ) { continue; }
			}
			
			// Clean property and value
			$sanitized[] = "{$property}: {$value}";
		}
		
		// Return to CSS style="" syntax
		return \implode( '; ', $sanitized );
	}
	
	/**
	 *  Convert node attribute and values to safe node type
	 *  
	 *  @param DOMElement	$node		Original DOM element node
	 *  @param DOMElement	$new_node	New filtered node
	 *  @param string	$attr		Node attribute
	 *  @param array	$rule		Filter definition
	 */
	public static function attribute( 
		\DOMElement	$node, 
		\DOMElement	$new_node, 
		string		$attr, 
		array		$rule 
	) : void {
		$value		= $node->getAttribute( $attr );
		if ( !\preg_match( '/^[a-z][a-z0-9_\-]*$/i', $attr ) ) { return; }
		
		// Limited subset of allowed values
		if ( isset( $rule['allowed'] ) ) {
			if ( \is_array( $rule['allowed'] ) ) {
				if ( Util::value_exists_ci( $value,  $rule['allowed'] ) ) {
					$new_node->setAttribute( $attr, $value );
				}
				return;
			
			} else {
				if ( 0 === \strcasecmp( ( string ) $rule['allowed'], $value ) ) {
					$new_node->setAttribute( $attr, $value );
				}
				return;
			}
		}
		
		$sanitizer	= 
		match( true ) {
			isset( $rule['filter'] )	&& 
			\defined( $rule['filter'] )	&& 
			\is_int( \constant( $rule['filter'] ) )
				=> function( $v ) use ( $rule ) {
					$filter		= \constant( $rule['filter'] );
					$options	= $rule['options'] ?? [];
					$flags		= 0;
				
					if ( 	
						!empty( $rule['flags'] )	&& 
						\is_array( $rule['flags'] ) 
					) {
						foreach ( $rule['flags'] as $flag ) {
							if ( \defined( $flag ) ) {
								$flags |= \constant( $flag );
							}
						}
					}
					
					return
					\filter_var( $v, $filter, [ 'flags' => $flags, 'options' => $options ] );
				},
			
			isset( $rule['callback'] ) && \is_callable( $rule['callback'] ) 
				=> fn( $v ) => \call_user_func( $rule['callback'], $v ),
			
			default	=> fn( $v ) => static::escape_text( $v, false, false )
		};
		
		$sanitized = $sanitizer( $value );
		if ( $sanitized !== false && $sanitized !== null ) {
			$new_node->setAttribute( $attr, $sanitized );
		}
	}
	
	/**
	 *  Sanitize DOMNode
	 *  
	 *  @param DOMNode	$node		Element to filter
	 *  @param DOMNode	$parent		Parent element
	 *  @return DOMNode
	 */
	public static function escape_node( \DOMNode $node, \DOMNode $parent ) : \DOMNode {
		$name		= \strtolower( $node->nodeName );
		if ( !\preg_match( '/^[a-z][a-z0-9\-]*$/', $name ) ) { $name = 'div'; }
		
		$inner_html	= '';
		foreach ( $node->childNodes as $child ) {
			$inner_html .= $node->ownerDocument->saveHTML( $child );
		}
		
		$new_node	= $parent->ownerDocument->createElement( $name );
		$new_node->appendChild( 
			$parent->ownerDocument->createTextNode( static::escape_text( $inner_html ) ) 
		);
		return $new_node;
	}

	/**
	 *  Convert text block to filtered HTML
	 *  
	 *  @param string	$html		Raw content
	 *  @param array	$tag_map	Whitelisted tags and attributes
	 *  @return string
	 */
	public static function html( string $html, array $tag_map ) : string {
		static $ierr;
		
		$ierr	??= \libxml_use_internal_errors( true );
		$doc	= new \DOMDocument();
		
		$doc->loadHTML(
			'<meta http-equiv="Content-Type" content="text/html; charset=utf-8">'.
				$html,
			\LIBXML_HTML_NOIMPLIED	|
			\LIBXML_HTML_NODEFDTD	|
			\LIBXML_NOERROR		|
			\LIBXML_NOWARNING	|
			\LIBXML_NOXMLDECL	|
			\LIBXML_COMPACT		|
			\LIBXML_NOCDATA		|
			\LIBXML_NONET
		);
		
		\libxml_clear_errors();
		
		$cleaned	= new \DOMDocument();
		$cleaned->formatOutput = true;
		
		$clean_node	= 
		function( $node ) use ( $cleaned, $tag_map, &$clean_node ) {
			if ( $node instanceof \DOMText) {
				return $cleaned->createTextNode( $node->nodeValue );
			}
			
			if ( !$node instanceof \DOMElement ) { return null; }
			
			$tag		= null; // Default
			$original_tag	= $node->nodeName;
			foreach ( $tag_map as $key => $rules ) {
				if ( 0 === \strcasecmp( $key, $original_tag ) ) {
					$tag = $key; // Assign if valid
					break;
				}
				
			 	$alias = $rules['alias'] ?? [];
				if ( !\is_array( $alias ) ) { continue; }
				
				if ( Util::value_exists_ci( $original_tag, $alias ) ) {
					$tag = $key;
					break;
				}
			}
		
			// Not found
			if ( null === $tag ) { return null; }
			
			$new_tag	= 
			\preg_match( '/^[a-z][a-z0-9_\-]*$/i', $tag ) 
				? \strtolower( $tag )
				: 'div';
				
			// Special cases
			if ( \in_array( $new_tag, [ 'code', 'pre', 'kbd' ], true ) ) {
				return static::escape_node( $node, $cleaned );
			}
			
			$new_node	= $cleaned->createElement( $new_tag );
			$attr_rules	= $tag_map[$tag]['attributes'] ?? [];
			
			foreach ( $attr_rules as $attr => $rule ) {
				// Skip if not in whitelist at all
				if ( !$node->hasAttribute( $attr ) ) { continue; }
				
				static::attribute( $node, $new_node, $attr, $rule );
			}
			
			if ( $node->hasChildNodes() ) {
				foreach ( $node->childNodes as $child ) {
					$clean_child = $clean_node( $child );
					if ( $clean_child ) {
						$new_node->appendChild( $clean_child );
					}
				}
			}
			
			return $new_node;
		};
		
		foreach ( $doc->childNodes as $child ) {
			if ( !( $child instanceof \DOMNode ) ) { continue; }
			
			$sanitized = $clean_node( $child );
			if ( !$sanitized ) { continue; }
			
			$cleaned->appendChild( $sanitized );
		}
		
		return $cleaned->saveHTML();
	}
}


/**
 *  @class Storage, reading, and writing
 */
final class Storage {
	
	const BASE_OPTIONS	= [
		'write_depth'	=> 10,
		'tmp_ext'	=> '.tmp',
		'bkp_ext'	=> '.bkp',
		'lock_type'	=> 'file',
		'lock_tries'	=> 3,
		'lock_wait'	=> 10,
		'lock_stale'	=> 600,
		'temp_stale'	=> 3600,
		'writable'	=> [ 'cache', 'data', 'storage', 'uploads', 'media' ]
	];
	
	/**
	 *  Storage configuration settings helper
	 *  
	 *  @param array	$new_options	Override presets
	 *  @return array
	 */
	public static function options( ?array $new_options = null ) : array {
		static $options;
	 	$options ??= static::BASE_OPTIONS;
		
		if ( !empty( $new_options ) ) {
			$options = \array_replace_recursive( $options, $new_options );
		}
		
		return $options;
	}
	
	/**
	 *  Generate unique write key
	 *  
	 *  @return string
	 */
	public static function get_id() : string {
		return Util::get_id( 'storage', true );
	}
	
	/**
	 *  File size helper
	 *  
	 *  @param string	$fpath		Location on disk
	 *  @return int
	 */
	public static function file_size( string $fpath ) : int {
		$fsize		= @\filesize( $fpath );
		if ( false === $fsize ) { return 0; }
		
		return $fsize;
	}
	
	/**
	 *  Last modified time helper
	 *  
	 *  @param string	$fpath		Location on disk
	 *  @return int
	 */
	public static function file_time( string $fpath ) : int {
		return ( int )( @\filemtime( $fpath ) ?: 0 );
	}
	
	/**
	 *  File mime-type detection helper
	 *  
	 *  @param string	$fpath		Fixed file path
	 *  @return string
	 */
	public static function file_mime( string $fpath ) : string {
		static $finfo;
		static $text_types = [
			'txt'	=> 'text/plain',
			'css'	=> 'text/css',
			'js'	=> 'application/javascript',
			'svg'	=> 'image/svg+xml',
			'vtt'	=> 'text/vtt',
			'json'	=> 'application/json',
			'xml'	=> 'application/xml',
			'html'	=> 'text/html',
			'csv'	=> 'text/csv',
			'md'	=> 'text/markdown'
		];
		
		$ext	= \strtolower( \pathinfo( $fpath, \PATHINFO_EXTENSION ) );
		
		// Simpler text types
		if ( isset( $text_types[$ext] ) ) {
			return $text_types[$ext];
		}
		
		$finfo	??= new \finfo( \FILEINFO_MIME_TYPE );
		$mime	= $finfo->file( $fpath );
		return $mime ?: 'application/octet-stream';
	}
	
	/**
	 *  File opening helper
	 *  
	 *  @param string	$fpath		Location on disk
	 *  @param string	$mode		File opening mode
	 *  @return mixed
	 */
	public static function file_open( string $fpath, string $mode = 'rb' ) {
		$mode		= Sanitize::normalize_fmode( $mode );
		if ( empty( $mode ) )  {
			throw new 
			\InvalidArgumentException( 'Invalid file open mode' );
		}
		
		$handle		= \fopen( $fpath, $mode );
		if ( false === $handle ) {
			\error_log( "Unable to open file '{$fpath}' with mode '{$mode}'" );
			
			throw new 
			\RuntimeException( 'Error obtaining file read handle' );
		}
		return $handle;
	}
	
	/**
	 *  Generate an in-memory file hash
	 *  
	 *  @param string	$fpath		Location on disk
	 *  @return mixed 			String hash on success or false
	 */
	public static function file_hash( string $fpath ) : string|false {
		if ( !\is_readable( $fpath ) ) { return false; }
		
		$handle	= @\fopen( $fpath, 'rb' );
		if ( !$handle ) { return false; }
		
		$out	= '';
		try {
			$ctx	= \hash_init( 'sha256' );
			while( true ) {
				$chunk = \fread( $handle, 8192 );
				if ( false === $chunk ) {
					throw new 
					\RuntimeException( "Error reading file during hashing" );
				}
				
				if ( '' === $chunk ) { break; }
				\hash_update( $ctx, $chunk );
			}
			
			$out = \hash_final( $ctx );
			
		} finally {
			if ( 'stream' === \get_resource_type( $handle ) ) {
				\fclose( $handle );
			}
		}
		return $out;
	}
	
	/**
	 *  Obtains directory type exclusive lock with retry
	 *  
	 *  @param string	$lock_file	File location for lock
	 *  @param int		$tries		Number tries before abandoning lock
	 *  @return bool
	 */
	public static function dirtype_lock( string $lock_file, int $tries = 3 ) : bool {
		$lock_dir	= $lock_file . '.lockdir';
		$start		= time();
		
		while ( $tries > 0 ) {
			// Try to acquire lock atomically
			if ( !\mkdir( $lock_dir ) && !\is_dir( $lock_dir ) ) {
				$tries--;
				$t = 0; // Silence IDE "positive int" error
				\time_nanosleep( $t, 100000 );
				continue;
			}
			
			\register_shutdown_function( function() use ( $lock_dir ) {
				@\rmdir( $lock_dir );
			} );
			return true;
		}
		
		return false;
	}
	
	/**
	 *  Obtains an exclusive file lock with retry
	 *  
	 *  @param mixed	$handle		File handle
	 *  @param int		$tries		Number of attempts
	 *  @return bool 			True on success
	 */
	public static function filetype_lock( &$handle, int $tries = 3 ) : bool {
		$locked	= false;
		for ( $i = 0; $i < $tries; $i++ ) {
			if ( \flock( $handle, \LOCK_EX | \LOCK_NB ) ) {
				$locked = true;
				break;
			}
			$t = 0;
			\time_nanosleep( $t, 100000 );
		}
		
		return $locked;
	}
	
	/**
	 *  Remove stale locks that are no longer needed
	 *  
	 *  @param string	$lock_file	Original file location for lock
	 *  @param string	$type		File or directory lock selector
	 *  @param int		$max_age	Maximum age before lock is considered stale
	 */
	public static function clean_stale_lock(
		string		$lock_file, 
		string		$type, 
		int		$max_age 
	) : void {
		$check = 
		( 0 === \strcasecmp( 'file', $type ) ) 
			? $lock_file 
			: $lock_file . '.lockdir';
			
		$mtime = @\filemtime( $check );
		if ( $mtime !== false && $mtime < time() - $max_age ) {
			
			if ( \is_file( $check ) ) { @\unlink( $check ); }
			elseif ( \is_dir( $check ) ) { @\rmdir( $check ); } 
			
			\error_log( "Stale lock for '{$lock_file}' removed" );
		}
	}
	
	/**
	 *  Remove directory of filetype lock
	 *  
	 *  @param mixed	$handle		File handle
	 *  @param string	$lock_file	File lock path
	 */
	public static function release_lock( &$handle, string $lock_file ) : void {
		$ltype	= static::options()['lock_type'];
		if ( 0 === \strcasecmp( 'file', $ltype ) ) {
			if ( null === $handle ) { return; }
			if ( $handle instanceof \SplFileObject ) {
				@$handle->flock( \LOCK_UN );
				$handle = null;
			} elseif ( \is_resource( $handle ) ) {
				@\flock( $handle, \LOCK_UN );
				@\fclose( $handle );
			}
			return;
		}
		
		$lock_dir	= $lock_file . '.lockdir';
		
		if ( \is_dir( $lock_dir ) ) { @\rmdir( $lock_dir ); }
	}
	
	/**
	 *  Close any given open file streams
	 *  
	 *  @param array	$files		List of file resources
	 */
	public static function close_files( array $files ) : void {
		foreach( $files as &$item ) {
			if ( $item instanceof \SplFileObject ) { $item = null; }
			if (  \is_resource( $item ) && 'stream' === \get_resource_type( $item ) ) {
				\fclose( $item );
			}
		}
	}
	
	/**
	 *  Check wait time before lock timeout
	 *  
	 *  @param string	$lock_file	File lock path
	 *  @param int		$start		Time start in seconds
	 *  @param int		$max_wait	Maximum wait time in seconds before timing out
	 *  @return bool
	 */
	public static function check_wait( string $lock_file, int $start, int $max_wait ) : bool {
		if ( time() - $start > $max_wait ) {
			\error_log( "Timeout while waiting for lock: {$lock_file}" );
			return false;
		}
		
		$t = 0;
		\time_nanosleep( $t, 100000 );
		return true;		
	}
	
	/**
	 *  Obtain file lock (directory of filetype) with a given access mode
	 *  
	 *  @param string	$lock_file	File lock path
	 *  @param string	$mode		File open mode
	 *  @return mixed
	 */
	public static function lock_file( string $lock_file, string $mode ) : mixed {
		$options	= static::options();
		$tries		= $options['lock_tries'];
		$type		= $options['lock_type'];
		
		$max_wait	= $options['lock_wait'];
		$max_age	= $options['lock_stale'];
		$start		= time();
		
		$handle		= null;
		
		// Clean any previous locks
		static::clean_stale_lock( $lock_file, $type, $max_age );
		
		$get_lock	= 
		function() use ( &$handle, $tries, $type, $lock_file ) {
			return ( 0 === \strcasecmp( 'file', $type ) )
				? static::filetype_lock( $handle, $tries )
				: static::dirtype_lock( $lock_file, $tries );
		};
		
		// Attempt lock
		while ( true ) {
			$handle = \fopen( $lock_file, $mode );
			if ( $handle && $get_lock() ) { return $handle; }
			
			if ( !static::check_wait( $lock_file, $start, $max_wait ) ) {
				static::release_lock( $handle, $lock_file );
				return false; 
			}
			
			$t = 0;
			\time_nanosleep( $t, 100000 );
		}
	}
	
	/**
	 *  Traverse upward from starting path to obtain a writable directory
	 *  
	 *  @param string	$start		Starting path. Stops if this is already writable
	 *  @param string|array	$target		List of directory names
	 *  @param int		$max_depth	Maximum traversal depth
	 *  @return string|null 		Found writable or defaults to system temp dir
	 */
	public static function find_writable(
		string		$start, 
		string|array	$target, 
		int		$max_depth	= 10 
	) : ?string {
		if ( empty( $target ) ) { return null; }
		
		$names = 
		\array_filter(
			\is_array( $target ) ? $target : [ $target ],
			fn( $name ) => \is_string( $name ) && '' !== $name
		);
		
		if ( empty( $names ) ) { return null; }
		
		$depth	= $max_depth;
		$dir	= \realpath( $start );
		while ( 
			false !== $dir			&& 
			$dir !== \dirname( $dir )	&& 
			$depth > 0
		) {
			foreach ( $names as $check ) {
				$child = $dir . \DIRECTORY_SEPARATOR . $check;
				if ( 
					\is_dir( $child )	&& 
					\is_writable( $child )	&& 
					\is_readable( $child ) 
				) { return $child; }
			}
			
			$parent = \dirname( $dir );
			
			// Reached root?
			if ( $parent === $dir ) { break; }
			
			$dir = $parent;
			$depth--;
		}
		
		return \sys_get_temp_dir();
	}
	
	/**
	 *  Main writable directory
	 *  
	 *  @return string
	 */
	public static function base() : string {
		$options	= static::options();
		$dirs		= 
		$options['writable'] ?? [ 'cache', 'data', 'storage', 'uploads', 'media' ];
		
		if ( isset( $options['storage_dir'] ) ) {
			return $options['storage_dir'];
		}
		
		$storage_dir	= Environment::storage_dir();
		if ( !empty( $storage_dir ) ) {
			static::options( [ 'storage_dir' => $storage_dir ] );
			return $storage_dir;
		}
		
		// Try enviornment for writable directory
		$env_storage	= \getenv( 'STORAGE_DIR' );
		$storage	= ( $env_storage && \is_writable( $env_storage ) )
			? $env_storage
			: null;
		
		// Search up from current directory for a writable folder
		// Default behavior is not to do this
		if ( empty( $storage ) && Environment::get_constant( 'SEARCH_WRITABLE', false ) ) {
			$storage = static::find_writable( __DIR__, $dirs );
		}
		
		if ( empty( $storage ) ) {
			$dlist	= \implode( ', ', $dirs );
			$msg	= 
			"Storage directory not defined. " . 
			"Set STORAGE_DIR constant or create writable folder named one of: {$dlist}";
			
			\error_log( $msg );
			throw new
			\RuntimeException( 'Unable to discover storage directory' );
		}
		
		$storage_dir	= Environment::normalize_path( $storage );
		static::options( [ 'storage_dir' => $storage_dir ] );
		return $storage_dir;
	}
	
	/**
	 *  Create a backup file name of given file
	 *  
	 *  @param string	$name		Target file name
	 *  @return string			Backup file path
	 */
	public static function backup_path( string $name ) : string {
		$ext	= static::options()['bkp_ext'] ?? '.bkp';
		$base	= \basename( $name );
		do {
			$bkp = static::base()
				. $base . '.' 
				. Util::timestamp( 'Y-m-d_H-i-s_' ) 
				. \uniqid( '', true ) . $ext;
		} while ( \file_exists( $bkp ) );
		
		return $bkp;
	}
	
	/**
	 *  Clean any temporary files in storage location
	 *  
	 *  @param string	$path		Sub path in base storage location
	 */
	public static function temp_cleanup( string $path ) : void {
		static $cleanup	= [];
		if ( isset( $cleanup[$path] ) ) { return; }
		
		$options	= static::options();
		$stale		= $options['temp_stale'];
		$cleanup[$path]	= true;
		$pattern	= $path . '.*' . ( $options['tmp_ext'] ?? '.tmp' );
		
		\register_shutdown_function( function() use( $pattern, $stale ) {
			$check = time() - $stale;
			try {
				foreach ( \glob( $pattern, \GLOB_NOSORT ) as $file ) {
					$mtime = \filemtime( $file );
					if ( false !== $mtime && $mtime < $check ) { 
						@\unlink( $file );
					}
				}
			} catch( \Throwable $e ) {
				\error_log( 
					"Error deleting temp {$pattern}: {$e->getMessage()}" 
				);
			}
		} );
	}
	
	/**
	 *  Append data to given file with optional lock
	 *  
	 *  @param string	$path		Writable file location
	 *  @param string	$data		New data to append
	 *  @param bool		$block		Obtain lock, if true
	 *  @return bool 			True on success
	 */
	public static function append( string $path, string $data, bool $block = false ) : bool {
		$id	= static::get_id();
		$handle	= @\fopen( $path, 'a' );
		if ( !$handle || !\is_resource( $handle ) ) {
			\error_log( "Unable to open log file '{$path}' by {$id}" );
			return false;
		}
		
		$mode	= $block ? \LOCK_EX : \LOCK_EX | \LOCK_NB;
		if ( !@\flock( $handle, $mode ) ) {
			if ( \is_resource( $handle ) ) { \fclose( $handle ); }
			\error_log( "Unable to acquire lock on log file '{$path}' by {$id}" );
			return false;
		}
		
		$result	= @\fwrite( $handle, $data . \PHP_EOL );
		if ( false === $result ) {
			\error_log( "Write failed for '{$path}' by {$id}" );
		}
		
		if ( \is_resource( $handle ) ) {
			\flock( $handle, \LOCK_UN );
			\fclose( $handle );
		}
		
		return false !== $result;
	}
	
	/**
	 *  Write new data to file with lock
	 *  
	 *  @param string	$path		Writable file location
	 *  @param string	$data		New data to write
	 *  @return bool 			True on success
	 */
	public static function write_file( string $path, string $data ) : bool {
		// Unique lock signature
		$id		= static::get_id();
		
		// Check if able to overwrite
		if ( \file_exists( $path ) && !\is_writable( $path ) ) {
			$msg	= "Target file exists, but is not writable";
			\error_log( $msg . ": path '{$path}' by {$id}" );
			
			throw new 
			\RuntimeException( $msg );
		}
		
		$options	= static::options();
		$lock_file	= $path . '.lock';
		$ext		= $options['tmp_ext'] ?? '.tmp';
		$tmp_handle	= null;
		$lock_handle	= false;
		$rnb		= \bin2hex( \random_bytes( 4 ) );
		$tmp_file	= "{$path}.{$id}.{$rnb}.{$ext}";
		
		try {
			$lock_handle	= static::lock_file( $lock_file, 'c+' );
		} catch( \Throwable $e ) {
			$msg		= "Unable to acquire lock";
			\error_log( $msg . " for '{$lock_file}' by {$id}: {$e->getMessage()}" );
			
			throw new 
			\RuntimeException( $msg );
		}
		
		if ( !$lock_handle ) { // Usually shouldn't come this far if there was an error
			$msg		= "Unable to acquire lock";
			\error_log( $msg . " for '{$lock_file}' by {$id}" );
			
			throw new 
			\RuntimeException( $msg );
		}
		
		try {
			$tmp_handle	= \fopen( $tmp_file, 'c' );
		} catch( \Throwable $e ) {
			$msg		= "Unable to create temp file";
			\error_log( $msg . " '{$tmp_file}' by {$id}: {$e->getMessage()}" );
			
			throw new 
			\RuntimeException( $msg );
		}
		
		if ( !$tmp_handle ) { // Above catch failed for some reason
			$msg		= "Unable to create temp file";
			static::release_lock( $lock_handle, $lock_file );
			\error_log( $msg . " '{$tmp_file}' by {$id}" );
			
			throw new 
			\RuntimeException( $msg );
		}
		
		// Write and finish
		$state = \fwrite( $tmp_handle, $data );
		if ( false === $state || $state < \strlen( $data ) ) {
			$msg		= "Failed to write temp file";
			@\fclose( $tmp_handle );
			static::release_lock( $lock_handle, $lock_file );
			\error_log( $msg . " {$tmp_file} by {$id}" );
			
			throw new 
			\RuntimeException( $msg );
		}
		
		// Done write, prepare to move
		@\fclose( $tmp_handle );
		
		// Cleanup
		if ( \file_exists( $path ) && !\is_writable( $path ) ) {
			$msg	= "Target file is not writable";
			static::release_lock( $lock_handle, $lock_file );
			\error_log( $msg . ": path '{$path}' by {$id}" );
			
			throw new 
			\RuntimeException( $msg );
		}
		
		// Move temp to permanent location
		if ( !\rename( $tmp_file, $path ) ) {
			if ( !\copy( $tmp_file, $path ) || !\unlink( $tmp_file ) ) {
				$msg	= "Failed to replace file";
				static::release_lock( $lock_handle, $lock_file );
				\error_log( $msg . ": path'{$path}' with '{$tmp_file}' by {$id}" );
				
				throw new 
				\RuntimeException( $msg );
			}
		}
		
		static::release_lock( $lock_handle, $lock_file );
		static::temp_cleanup( $path );
		return true;
	}
	
	/**
	 *  Rename if a file by that name already exists in destination
	 *  
	 *  @param string	$path		Original file name
	 *  @return string
	 */
	public static function dup_rename( string $path ) : string {
		$info	= \pathinfo( $path );
		$ext	= Sanitize::sfilename( $info['extension'] ?? '' );
		$name	= Sanitize::sfilename( $info['filename'] );
		$dir	= $info['dirname'];
		$file	= $path;
		$i	= 0;
		
		while ( \file_exists( $file ) ) {
			$file = Text::slash_path( $dir, true ) . 
				$name . '_' . $i++ . 
				\rtrim( '.' . $ext, '.' );
		}
		
		return $file;
	}
	
	/**
	 *  Given a compelete file path, prefix a term to the filename and 
	 *  return a unique file name path
	 *  
	 *  @param string	$path		Original file path
	 *  @param string	$prefix		Path prepend fragment
	 *  @param bool		$overwrite	Prevent duplicates by overwriting file path
	 *  @return string
	 */
	public static function prefix_path(
		string	$path, 
		string	$prefix, 
		bool	$overwrite	= false 
	) : string {
		$fname	= 
		\rtrim( \dirname( $path ), \DIRECTORY_SEPARATOR ) . 
			\DIRECTORY_SEPARATOR . 
			$prefix . \basename( $path );
		
		// Avoid duplicates?
		return $overwrite ? $fname : static::dup_rename( $fname );
	}
	
	/**
	 *  Get iterator to a list of files from given base diretory 
	 * 
	 *  @param string	$base		Root path to files
	 *  @return \RecursiveIteratorIterator|null
	 */
	public static function files_as_iterator( string $base ) : \RecursiveIteratorIterator|null {
		$base		= \rtrim( $base,  '/\\' );
		if ( @!\is_dir( $base ) || @!\is_readable( $base ) ) { 
			return null;
		}
		
		$dir		= 
		new \RecursiveDirectoryIterator( 
			$base, 
			\FilesystemIterator::FOLLOW_SYMLINKS	| 
			\FilesystemIterator::KEY_AS_FILENAME	| 
			\FilesystemIterator::SKIP_DOTS
		);
		
		return 
		new \RecursiveIteratorIterator( 
			$dir, 
			\RecursiveIteratorIterator::LEAVES_ONLY,
			\RecursiveIteratorIterator::CATCH_GET_CHILD
		);
	}
}


/**
 *  @class Logging and message handling
 */
final class Logger extends Instance {
	
	/**
	 *  @var array{file:string, message:string} Message and file pairs
	 */
	private array $cache	= [];
	
	/**
	 *  @var array<string, int> Log level proiority
	 */
	private array $priority	= [ 
		'DEBUG'		=> 0, 
		'INFO'		=> 1, 
		'NOTICE'	=> 2, 
		'WARN'		=> 3, 
		'ERROR'		=> 4 
	];
	
	/**
	 *  Logging constructor
	 *  
	 *  @param int		$max_retention		Days to retain archived logs
	 *  @param int		$max_size		Maximum file size before rollover
	 *  @param string	$default_level		Default logging level, 'INFO' fallback
	 *  @param string	$default_log		Base log file name, defaults to 'messages.log'
	 */
	public function __construct( 
		public readonly int	$max_retention, 
		public readonly int	$max_size, 
		public readonly string	$default_level,
		public readonly string	$default_log
	) {}
	
	public static function create(
		?int	$max_retention	= null,
		?int	$max_size	= null,
		?string	$default_level	= null,
		?string	$default_log	= null
	) : static {
		static $vars		= [];
		$max_retention		??= ( int ) Environment::get_constant( 'LOG_MAX_RETENTION', 7 );
		$max_size		??= ( int ) Environment::get_constant( 'LOG_MAX_SIZE', 5242880 );
		$default_level		??= Environment::get_constant( 'LOG_LEVEL', 'INFO' );
		$default_log		??= Environment::get_constant( 'LOG_FILE', 'messages.log' );
		$params	= [ 
			$max_retention,
			$max_size,
			$default_level,
			$default_log
		];
		
		// Avoid creating a new instance with same params
		$key		= \hash( 'sha256', \print_r( $params, true ) );
		if ( isset( $vars[$key] ) ) { return $vars[$key]; }
		
		$vars[$key] = new static( ...$params );
		return $vars[$key];
	}
	
	/**
	 *  Generate a unique log ID
	 *  
	 *  @return string
	 */
	public static function get_id() : string {
		return Util::get_id( 'log', false );
	}
	
	/**
	 *  Set or get default logging level threshold for detail
	 *  
	 *  @param string	$level		Logging level
	 *  @return mixed
	 */
	private function check_level( string $level ) : ?string {
		$level		= \strtoupper( $level );
		$check		= $this->priority[$this->default_level] ?? 1;
		$threshold	= $this->priority[$level] ?? 1;
		return $check >= $threshold ? $level : null;
	}
	
	/**
	 *  Full log file storage location
	 *  
	 *  @param string	$fname		Fallback log file name
	 *  @return string
	 */
	private function file_log( ?string $fname = null ) : string {
		$fname ??= $this->default_log;
		return Storage::base() . $fname;
	}
	
	/**
	 *  Check if custom log file location is valid. I.E. Within the storage folder
	 *  
	 *  @param string	$path		Storage path on disk
	 *  @return bool
	 */
	private function file_valid( string $path ) : bool {
		static $root;
		
		$root		??= \realpath( Storage::base() );
		$path		= Sanitize::path_traversal( $path );
		
		if ( empty( $path ) ) { return false; }
		if ( !\is_writable( \dirname( $path ) ) ) { return false; }
		return \str_starts_with( $path, $root );
	}
	
	/**
	 *  Remove stale log files rotated into archives
	 *  
	 *  @param string	$log_file	Base log file, rotated
	 */
	private function cleanup( string $log_file ) : void {
		// Retention defined, but zero? Skip deleting old files
		if ( empty( $this->max_retention ) ) { return; }
		
		$files		= \glob( $log_file . '.*.log' );
		if ( !$files ) { return; }
		
		$threshold	= time() - ( $this->max_retention * 86400 );
		foreach ( $files as $old ) {
			if ( !\is_file( $old ) || !\is_writable( $old ) ) { continue; }
			
			$mtime = \filemtime( $old );
			if ( !$mtime ) { continue; }
			
			if ( $mtime < $threshold ) {
				if ( !@\unlink( $old ) ) {
					\error_log( "Failed to delete old log file: {$old}" );
				}
			}
		}
	}
	
	/**
	 *  Set header fields on given log file
	 *  
	 *  @param string	$log_file	Writable file
	 *  @param string	$fields		Comma-delimited list of fields
	 */
	private function header_fields( string $log_file, string $fields ) : void {
		// Log field friendly date and time format
		$dt		= \gmdate( 'Y-m-d H:i:s' );
		$fields 	= 
		"'#Software: Bare \n#Date: {$dt}\n#Fields: {$fields}"; 

		if ( !Storage::append( $log_file, $fields, true ) ) {
			\error_log( "Failed to append fields to {$log_file}" );
			return;
		}
	}
	
	/**
	 *  Rotate given log file
	 *  
	 *  @param string	$log_file	Target log file location on disk
	 *  @param string	$fields		Log header fields
	 */
	private function rotate( string $log_file, string $fields ) : void {
		$fsize = Storage::file_size( $log_file );
		if ( !$fsize ) { 
			// New file? Set fields
			$this->header_fields( $log_file, $fields );
			return; 
		}
		
		if ( $fsize > $this->max_size ) {
			// Filename friendly date and time format
			$stamp		= \date( 'Ymd_His' );
			$archive	= "{$log_file}.{$stamp}.log";
			if ( !\rename( $log_file, $archive ) ) {
				\error_log( "Failed to archive log: {$log_file}" );
				return;
			}
			
			// Set header fields on rotate
			$this->header_fields( $log_file, $fields );
		}
		
		// Retention cleanup
		$this->cleanup( $log_file );
	}
	
	/**
	 *  Core log writer
	 *  
	 *  @param array	$sets		Log file location and message combination
	 */
	public function write( ?array $sets = null ) : void {
		static $reg	= false;
		
		// Register shutdown on first run
		if ( !$reg ) {
			$reg	= true;
			\register_shutdown_function( [ $this, 'write' ] );
		}
		
		// New message added to queue
		if ( null !== $sets ) {
			// Expand sets
			[ $log_file, $fields, $entry ] = $sets;
			
			if ( empty( $entry ) || empty( $log_file ) ) { return; }
			if ( !\is_string( $entry ) || !\is_string( $log_file ) ) { return; }
			
			if ( !$this->file_valid( $log_file ) ) {
				\error_log( "Log file {$log_file} is not usable" );
				return; 
			}
			
			$this->cache[] = [ $log_file, $fields, $entry ];
			return;
		}
		
		// Shutdown action, group by log file
		$grouped	= [];
		foreach ( $this->cache as $set ) {
			[ $log_file, $fields, $entry ] = $set;
			
			$grouped[$log_file]['fields']		= $fields;
			$grouped[$log_file]['entries'][]	= $entry;
		}
		
		// Rotate logs
		$base		= Storage::base();
		foreach ( $grouped as $log_file => $sets ) {
			$this->rotate( $log_file, $sets['fields'] );
			$data = \implode( \PHP_EOL, $sets['entries'] ) . \PHP_EOL;
			
			if ( !Storage::append( $log_file, $data, true ) ) {
				\error_log( "Failed to append batched messages to {$log_file} in {$base}" );
			}
		}
	}
	
	/**
	 *  Format message context to usable string
	 *  
	 *  @param string|array	$context	Message payload
	 */
	private function format_context( string|array $context ) : string {
		if ( !\is_array( $context ) ) { return $context; }
		
		$msg	= Util::json_uencode( $context );
		
		// Since PHP 8.3
		if ( !\json_validate( $msg ) ) {
			\error_log( "Invalid JSON generated for log context" );
			return '';
		}
		return Sanitize::spaces( $msg );
	}
	
	/**
	 *  Format log entry into useful and consistent format
	 *  
	 *  @param string	$msg		Base log message
	 *  @param string	$level		Priority level
	 *  @return string
	 */
	private function format_entry( string $msg, string $level = 'INFO' ) : string {
		$id		= static::get_id();
		$timestamp	= Util::timestamp();
		$script		= 
		Sanitize::spaces( \basename( $_SERVER['SCRIPT_NAME'] ?? 'unknown' ) );
		
		return "[{$timestamp}] [{$id}] [{$script}] [{$level}] {$msg}\n\n";
	}
	
	/**
	 *  Main log message handler
	 *  
	 *  @param array|string	$context	Logging context detail
	 *  @param string	$level		Logging level
	 *  @param string	$file		Optional log file location, defaults to log_file()
	 */
	private function message(
		string|array	$context,
		string		$level		= 'INFO',
		?string		$file		= null, 
		?string		$fields		= null
	) : void {
		$fields ??= "datetime, id, script, level, comment\n\n";
		if ( empty( $this->check_level( $level ) ) ) { return; }
		
		$msg	= $this->format_context( $context );
		$entry	= $this->format_entry( $msg, $level );
		$this->write( [ $this->file_log( $file ), $fields, $entry ] );
	}
	
	/**
	 *  Generic information message
	 *  
	 *  @param string|array	$context	Info message context
	 *  @param string	$file		Optinoal file name
	 */
	public function info( string|array $context, ?string $file = null ) : void {
		$this->message( $context, 'INFO', $file );
	}
	
	/**
	 *  Application-level warning
	 * 
	 *  @param string|array	$context	Warn message context
	 *  @param string	$file		Optinoal file name
	 */
	public function warn( string|array $context, ?string $file = null ) : void {
		$this->message( $context, 'WARN', $file );
	}
	
	/**
	 *  Halting error
	 *  
	 *  @param string|array	$context	Error message context
	 *  @param string	$file		Optinoal file name
	 */
	public function error( string|array $context, ?string $file = null ) : void {
		$this->message( $context, 'ERROR', $file );
	}
	
	/**
	 *  Status update for runtime analysis
	 *  
	 *  @param string|array	$context	Debug message context
	 *  @param string	$file		Optinoal file name
	 */
	public function debug( string|array $context, ?string $file = null ) : void {
		$this->message( $context, 'DEBUG', $file );
	}
	
	/**
	 *  Format web message log
	 *  
	 *  @param int		$code		HTTP Status code
	 *  @param string|array	$context	Logging context detail
	 *  @param Request	$request	Current page request
	 */
	public function web( 
		int		$code, 
		string|array	$context, 
		Request		$request 
	) : void {
		static $fields	= 
		"date, time, sc-status, c-host, s-ip, cs-method, cs-useragent, cs-uri, sc-comment\n";
		
		static $store;
		$store	??= Environment::get_constant( 'WEB_LOG_FILE', 'visitors.log' );
		
		$msg	= $this->format_context( $context );
		$ua	= Sanitize::spaces( $request->headers_raw['USER_AGENT'] ?? 'unknown' );
		$uri	= Sanitize::spaces( '' === $request->uri ? 'unknown' : $request->uri );
		$host	= Sanitize::spaces( '' === $request->host_raw ? 'unknown' : $request->host_raw );
		$me	= $request->method;
		$ip	= $request->ip;
		
		$dt	= \gmdate( 'Y-m-d H:i:s' );
		
		$entry	= \trim( "{$dt} {$code} {$host} {$ip} {$me} {$ua} {$uri} {$msg}" );
		$this->write( [ $this->file_log( $store ), $fields, $entry ] );
	}
}


/**
 *  @class Request and query
 */
final class Request {
	
	/**
	 *  Maximum input read chunk size
	 */
	private const MAX_CHUNK		= 8192;
	
	/**
	 *  Max post handling size
	 */
	private const MAX_POST		= 5242880;
	
	/**
	 *  File field keys
	 */
	private const FILE_FIELDS	= 
	[ 'name', 'type', 'tmp_name', 'error', 'size', 'full_path' ];
	
	/**
	 *  @var false|string Input stream body
	 */
	private mixed $body;
	
	/**
	 *  @var array Uploads
	 */
	private array $files;
	
	/**
	 *  Request contstructor
	 *  
	 *  @param string	$id			Unique sortable identifier
	 *  @param string	$timestamp		ISO 8601 format timestamp
	 *  @param string	$method			Raw sent method
	 *  @param string	$method_effective	Application overridden method
	 *  @param string	$host_raw		Raw host name
	 *  @param string	$host_forwarded		Processed host from forwarded data
	 *  @param string	$host_effective		Forwarded host or raw host as sent
	 *  @param string	$host_intended		Sanitized host from $host_effective
	 *  @param string	$host_ascii		Unicode to ASCII formatted host
	 *  @param string	$scheme			http, https etc...
	 *  @param string	$protocol		1.0, 1.1 etc...
	 *  @param string	$origin			Formatted as scheme://host:port
	 *  @param string	$uri			Raw request URI
	 *  @param string	$query			Trailing querystring
	 *  @param string	$url			Full URL in origin/uri?querystring format
	 *  @param array	$headers_raw		Raw headers as sent by the visitor
	 *  @param array	$headers_semantic	Processed or passed headers
	 *  @param array	$forwarded		Proxy forwarded data including host and raw IP,
	 *  @param array	$context		Construction context passed along to handlers,
	 *  @param string	$ip			Extracted and validated IP from forwarded data
	 */
	public function __construct(
		public readonly string	$id,
		public readonly string	$timestamp,
		
		// Method
		public readonly string	$method,
		public readonly string	$method_effective,
		
		// Host
		public readonly string	$host_raw,
		public readonly ?string	$host_forwarded,
		public readonly string	$host_effective,
		public readonly string	$host_intended,
		public readonly string	$host_ascii,
		
		// URL components
		public readonly string	$scheme,
		public readonly string	$protocol,
		public readonly string	$origin,
		public readonly string	$uri,
		public readonly string	$query,
		public readonly string	$url,
		
		// Headers
		public readonly array	$headers_raw,
		public readonly array	$headers_semantic,
		
		// Forwarded
		public readonly array	$forwarded,
		
		// Context
		public readonly array	$context,
		
		// IP Address
		public readonly string	$ip
	) {}
	
	private function read_input() : string|false {
		$src	= \fopen( 'php://input', 'r' );
		if ( false === $src ) { return false; }
		
		try {
			$data	= '';
			$size	= 0;
			
			while( !\feof( $src ) ) {
				$buf	= \min( static::MAX_CHUNK, static::MAX_POST - $size + 1 );
				$chunk	= \fread( $src, $buf );
				
				if ( false === $chunk ) { return false; }
				
				if ( '' === $chunk ) {
					if ( !\feof( $src ) ) { return false; }
					break;
				}
				$size	+= \strlen( $chunk );
				
				// Abort on exceeding max input
				if ( $size > static::MAX_POST ) { return false; }
				
				$data .= $chunk;
				unset( $chunk );
			}
		} finally {
			\fclose( $src );
		}
		
		return $data;
	}
	
	/**
	 *  Process file submissions into a consistent array
	 */
	private function read_files() : array {
		
		if ( empty( $_FILES ) ) { return []; }
		
		$fields		= self::FILE_FIELDS;
		$normalize	= 
		static function( array $file ) use ( &$normalize, $fields ) : array {
			$out = [];
			foreach ( $file['name'] as $key => $value ) {
				if ( \is_array( $value ) ) {
					$child	= [];
					foreach ( $fields as $field ) {
						$child[$field]	= $file[$field][$key] ?? [];
					}
					$out[$key] = $normalize( $child );
				} else {
					foreach ( $fields as $field ) {
						$out[$key][$field] = $file[$field][$key] ?? null;
					}
				}
			}
			return $out;
		};
		
		$out = [];
		foreach ( $_FILES as $key => $file ) {
			// Multiples
			if ( isset( $file['name'] ) && \is_array( $file['name'] ) ) {
				$out[$key] = $normalize( $file );
			// Single
			} else { $out[$key] = $file; }
		}
		
		return $out;
	}
	
	/**
	 *  One-time set current request body
	 *  
	 *  @param mixed	$value	Recommend setting this to be small
	 */
	public function set_body( mixed $value ) : void {
		// Write once
		if ( isset( $this->body ) ) {
			throw new 
			\RuntimeException( 'Unable to overwrite request body' );
		}
		
		$this->body = 
		match ( true ) { 
			\is_object( $value ), 
			\is_array( $value )	=> '',
			\is_bool( $value )	=> $value,
			default			=> ( string ) $value
		};
	}
	
	/**
	 *  Get request body, if set
	 */
	public function get_body() : mixed {
		$this->body ??= $this->read_input();
		return $this->body;
	}
	
	/**
	 *  Get any file submissions
	 */
	public function get_files() : array {
		$this->files ??= $this->read_files();
		return $this->files;
	}
}


/**
 *  @class Response and output handling
 */
class Response extends Instance {
	
	/**
	 *  @var array HTTP status codes and related metatdata
	 */
	private array $statuses;
	
	/**
	 *  Supported HTTP methods
	 */
	private const DEFAULT_ALLOWED	= 
	[ 'OPTIONS', 'GET', 'HEAD', 'POST', 'PUT', 'DELETE' ];
	
	
	/**
	 *  Core response class
	 *  
	 *  @param Config	$config		Configuration settings
	 *  @param Request	$request	Original client request
	 *  @param Logger	$logger		Event logger
	 *  @param int		$code		HTTP Status code
	 *  @param array	$headers	New response headers
	 *  @param mixed	$body		Output response body
	 */
	public function __construct( 
		public readonly Config	$config, 
		public readonly Request $request, 
		public readonly Logger	$logger,
		public		int	$code		= 200,
		public		array	$headers	= [],
		public		mixed	$body		= null
	) {}
	
	/**
	 * Create a new request instance
	 *  
	 *  @param Container	$container	Optional class container
	 *  @param int		$code		Optional HTTP Status code, defaults to 200
	 *  @param array	$headers	Default set of HTTP response headers
	 *  @param mixed	$body		Optional response body
	 */
	public static function create(
		?Container	$container	= null,
		?int		$code		= null,
		array		$headers	= [],
		mixed		$body		= null
	) : static {
		$container	??= Container::instance();
		$logger		= $container->get( Logger::class );
		$config		= $container->get( Config::class );
		$request	= $container->get( Request::class );
		$code		??= 200;
		
		return new static( $config, $request, $logger, $code, $headers, $body );
	}
	
	/**
	 *  Quick exit response
	 */
	public function check_finish() : void {
		if ( $this->code > 204 ) { exit(); }
	}
	
	public function should_terminate() : bool {
		return $this->code >= 300;
	}
	
	/**
	 *  Get configured HTTP status metadata
	 *  
	 *  @return array
	 */
	private function status_info() : array {
		$this->statuses ??= 
		$this->config->setting( 'http_status', [], 'array' );
		
		$info = $this->statuses[$this->code] ?? null;
		if ( 
			!\is_array( $info )		||
			!isset( $info['status'] )	||
			!isset( $info['category'] )	||
			!isset( $info['body'] )
		) {
			throw new 
			\InvalidArgumentException( "Unsupported HTTP status code: {$this->code}" );
		}
		return $info;
	}
	
	/**
	 *  Get individual status metadata
	 *  
	 *  @param string	$key		HTTP status meta label
	 *  @return mixed
	 */
	public function status_meta( ?string $key = null ) : mixed {
		$info = $this->status_info();
		return null === $key ? $info : ( $info[$key] ?? null );
	}
	
	/**
	 *  Helper to generate header with protocol and message
	 *  
	 *  @param array	$allow		Optional allow header values
	 */
	public function status( ?array $allow = null ) : void {
		$info	= $this->status_info();
		$msg	= $info['status'];
		if ( $this->code < 100 || $this->code > 599 || null === $msg ) {
			throw new 
			\InvalidArgumentException( "Code {$this->code} unsupported" );
		}
		
		$prot	= $this->request->protocol;
		$this->headers['Status'] = "HTTP/{$prot} {$this->code} {$msg}";
		if ( $this->code == 405 ) {
			$allow	??= 
			$this->config->setting( 'http_supported', static::DEFAULT_ALLOWED, 'array' );
			$vals	= 
			\implode( ', ', \array_unique( 
				\array_map( 'strtoupper', $allow ) 
			) );
			$this->headers['Allow'] = $vals;
		}
	}
	
	private function validate_header( mixed $key, mixed $value ) : void {
		if ( !\is_string( $key ) || !\is_string( $value ) ) {
			$msg = 'Header key and value fields must be strings';
			$this->logger->error( $msg );
			
			throw new 
			\InvalidArgumentException( $msg );
		}
		
		if ( !\preg_match( "/^[!#$%&'*+.^_`|~0-9A-Za-z-]+$/D", $key ) ) {
			$this->logger->error( "Invalid header key: {$key}" );
			
			throw new 
			\InvalidArgumentException( 'Invalid header name' );
		}
		if ( 
			\str_contains( $value, "\r" ) ||
			\str_contains( $value, "\n" ) 
		) {
			$this->logger->error( "Invalid header value: {$value} for key: {$key}" );
			
			throw new 
			\InvalidArgumentException( 'Invalid header value' );
		}
	}
	
	/**
	 *  Set expires header
	 *  
	 *  @param int		$ttl	Expiration Time to Live in seconds
	 *  @param bool 	$public	Can be private for E.G. For RPC requests
	 */
	public function set_expires( int $ttl, bool $public = true ) : void {
		$ttl	= \max( 0, $ttl );
		
		$this->headers['Cache-Control']	= 
			( $public ? 'public' : 'private' ) . "; max-age={$ttl}";
		$this->headers['Expires']	= 
			\gmdate( 'D, d M Y H:i:s', time() + $ttl ) . ' GMT';
	}
	
	/**
	 *  Output response header builder
	 *  
	 *  @param array	$headers	Set headers
	 *  @param bool		$ct_sent	Flag true if output is set via 'Content-Type'
	 *  @param bool		$lo_sent	Flag true if 'Location' is set
	 */
	public function build_headers( array $headers, &$ct_sent, &$lo_sent ) : void {
		foreach ( $headers as $key => $value ) {
			$this->validate_header( $key, $value );
			
			if ( 0 === \strcasecmp( $key, 'content-type' ) ) {
				$ct_sent = true;
			}
			if ( 0 === \strcasecmp( $key, 'location' ) ) {
				$lo_sent = true;
			}
			
			// Scrub duplicates
			foreach ( \array_keys( $this->headers ) as $existing ) {
				if ( 0 === \strcasecmp( $existing, $key ) ) {
					unset( $this->headers[$existing] );
				}
			}
			
			$this->headers[$key]	= $value;
		}
	}
	
	/**
	 *  Generate string content etag header
	 *  
	 *  @param string	$content	Client output content
	 *  @param bool		$wetag		Set weak etag if true
	 */
	public function content_etag( string $content, bool $wetag = true ) : void {
		$prefix	= $wetag ? 'W/' : '';
		$tag	= \hash( 'sha256', $content );
		
		$this->headers['Etag'] = "{$prefix}\"{$tag}\"";
	}
	
	/**
	 *  Clean the output buffer without flushing
	 *  
	 *  @param bool		$ebuf		End buffers
	 */
	public function end_buffers( bool $ebuf = false ) : void {
		if ( $ebuf ) {
			while ( \ob_get_level() > 0 ) { \ob_end_clean(); }
			return;
		}
		
		while ( \ob_get_level() && \ob_get_length() > 0 ) { \ob_clean(); }
	}
	
	/**
	 *  Flush and optionally end output buffers
	 *  
	 *  @param bool		$ebuf		End buffers
	 */
	public function flush_buffers( bool $ebuf = false ) : void {
		if ( $ebuf ) {
			while ( \ob_get_level() > 0 ) { \ob_end_flush(); }
		} else {
			while ( \ob_get_level() > 0 ) { \ob_flush(); }
		}
		\flush();
	}
	
	/**
	 *  Remove previously set headers, output
	 */
	public function scrub() : void {
		// Scrub output buffer
		$this->end_buffers();
		\header_remove( 'Pragma' );
		
		// This is best done in php.ini : expose_php = Off
		\header_remove( 'X-Powered-By' );
	}
	
	/**
	 *  Output response header helper
	 *  
	 *  @param array	$allow		Optional list of allowed request methods
	 */
	public function emit_headers( ?array $allow = null ) : void {
		if ( \headers_sent() ) { return; }
		
		$this->scrub();
		$this->status( $allow );
		foreach ( $this->headers as $key => $value ) {
			if ( 0 === \strcasecmp( $key, 'Status' ) ) { continue; }
			
			\header( "{$key}: {$value}" );
		}
	}
	
	/**
	 *  Set ignore user abort for large output streams
	 */
	public function ignore_abort() : void {
		static $ignore	= false;
		if ( $ignore ) { return; }
		
		if ( !\ignore_user_abort() ) {
			\ignore_user_abort( true );
		}
		$ignore		= true;
	}
	
	protected function allows_body() : bool {
		if ( 
			!$this->status_meta( 'body' ) || 
			'head' === $this->request->method
		) {  return false; }
		
		return true;
	}
	
	/**
	 *  Emit content, if any
	 */
	protected function emit_body() : void {
		if ( !$this->allows_body() ) { return; }
		if ( null !== $this->body && '' !== $this->body ) { echo $this->body; }
	}
	
	/**
	 *  Send all headers, flush buffers, and exit
	 */
	public function send_finish() : never {
		$this->emit_headers();
		
		// Emit body, if present
		$this->emit_body();
		exit(); 
	}
}


/**
 *  @class File streaming and output
 */
final class FileResponse extends Response {
	
	/**
	 *  Maximum output read chunk size
	 */
	private const MAX_CHUNK		= 8192;
	
	/**
	 *  File content output helper
	 *  
	 *  @param int		$length		Total content length to echo out
	 *  @param mixed	$handle		File handle
	 *  @param int		$offset		Seek offset position (only for ranged output)
	 */
	private function read_file( 
		int	$length, 
		mixed	$handle, 
		int	$offset		= 0 
	) : void {
		if ( !\is_resource( $handle ) ) {
			throw new 
			\InvalidArgumentException( 'Unusable file handle' );
		}
		
		if ( $length < 0 || $offset < 0 ) {
			throw new 
			\InvalidArgumentException( 'Invalid file offset or length' );
		}
		
		if ( 0 !== \fseek( $handle, $offset ) ) {
			throw new 
			\RuntimeException( 'Unable to seek file stream' );
		}
		
		$chunk	= $length;
		while( $chunk > 0 ) {
			if ( \connection_aborted() ) { break; }
			
			$rsize	= \min( static::MAX_CHUNK, $chunk );
			$data	= \fread( $handle, $rsize );
			if ( false === $data || '' === $data ) {
				throw new
			 	\RuntimeException( 'Unexpected end of file stream' );
			}
			
			echo $data;
			\flush();
			
			$chunk	-= \strlen( $data );
		}
	}
	
	private function set_headers( array $headers ) {
		$ct_sent	= false;
		$lo_sent	= false;
		$this->build_headers( $headers, $ct_sent, $lo_sent );
	}
	
	/**
	 *  Output requested range stream
	 *  
	 *  @param resource	$handle		Opened file resource
	 *  @param array	$meta		File metadata
	 *  @param array	$headers	Custom headers
	 *  @param array	$ranges		List of streaming ranges in [ start, end ] format
	 */
	private function stream_ranges(
		mixed	&$handle,
		array	$meta,
		array	$headers,
		array	$ranges
	) : void {
		// Header boudary marker 
		$boundary	= '';
		
		$this->code	= 206;
		if ( $this->allows_body() ) {
			// Header boudary marker 
			$boundary	= \bin2hex( \random_bytes( 6 ) );
			$headers	= 
			\array_merge( [
				"Content-Type"	=> "multipart/byteranges; boundary={$boundary}",
				"Accept-Ranges"	=> "bytes"
			], $headers );
		}
		$this->set_headers( $headers );
		$this->emit_headers();
		$this->flush_buffers( true );
		if ( !$this->allows_body() ) { return; }
		
		foreach ( $ranges as [ $start, $end ] ) {
			// Stop on connection interruption
			if ( \connection_aborted() ) { break; }
			
			$start	= \max( 0, $start );
			$end	= \min( $meta['content_length'] - 1, $end );
			if ( $start > $end || $start >= $meta['content_length'] ) {
				continue;
			}
			
			$length	= $end - $start + 1;
			
			// Range block header
			$header	= 
			"--{$boundary}\r\n" . 
			"Content-Type: {$meta['content_type']}\r\n" . 
			"Content-Length: {$length}\r\n" . 
			"Content-Range: bytes {$start}-{$end}/{$meta['content_length']}\r\n\r\n";
			
			echo $header;
			\flush();
			
			// Range chunk stream
			$this->read_file( $length, $handle, $start );
			echo "\r\n";
		}
		
		// End with boundary marker
		echo "--{$boundary}--\r\n";
		\flush();
	}
	
	/** 
	 *  Simple file sender
	 *  
	 *  @param resource	$handle		Opened file resource
	 *  @param array	$meta		File metadata
	 *  @param array	$headers	Custom headers
	 */
	private function stream_full( $handle, array $headers, array $meta ) : void {
		$length				= $meta['content_length'];
		$headers['Content-Length']	= ( string ) $length;
		$headers['Accept-Ranges']	??= 'bytes';
		
		$this->set_headers( $headers );
		$this->emit_headers();
		$this->flush_buffers( true );
		if ( $this->allows_body() ) {
			$this->read_file( $meta['content_length'], $handle );
		}
	}
	
	/**
	 *  Output intercept, logs the error while making the error page friendly
	 *  
	 *  @param Throwable	$e		Captured error
	 */
	private function handle_stream_error( \Throwable $e ) : void {
		$msg		= "File response error";
		$this->logger->error( $msg . ": {$e->getMessage()}" );
		
		if ( \headers_sent() ) { return; }
		
		$this->code	= 500;
		$this->headers	= [];
		$this->body	= $msg;
		$this->emit_headers();
		$this->flush_buffers( true );
		$this->emit_body();
	}
	
	/**
	 *  Direct stream or otherwise output file
	 *  
	 *  @param string	$path		Location on disk
	 *  @param array	$meta		File metadata
	 *  @param array	$headers	Preset file headers
	 *  @param array	$ranges		Optional streaming ranges
	 *  @param bool		$download	Force download if true
	 */
	public function stream_file(
		string	$path,
		array	$meta,
		?array	$headers	= null,
		?array	$ranges		= null,
		?bool	$download	= null
	): void {
		$headers	??= [ "Accept-Ranges" => "bytes" ];
		$download	= $ranges ? false : ( $download ?? false );
		
		if ( $download ) {
			$headers["Content-Disposition"] = 
			"attachment; filename=\"" . \basename( $path ) . "\"";
		}
		
		$this->code	= $headers['status'] ?? 200;
		
		$this->ignore_abort();
		$handle		= null;
		try {
			$handle = Storage::file_open( $path );
			if ( $ranges ) {
				$this->stream_ranges( $handle, $meta, $headers, $ranges );
			} else {
				$this->stream_full( $handle, $meta, $headers );
			}
		} catch ( \Throwable $e ) {
			$this->handle_stream_error( $e );
		} finally {
			if ( \is_resource( $handle ) ) { \fclose( $handle ); }
		}

		exit();
	}
}


/**
 *  @class Configuration settings and options
 */
final class Config extends Instance {
	
	/**
	 *  @var string Main configuration file location
	 */
	private readonly string $config_file;
	
	/**
	 *  @var string Config related log file location
	 */
	private readonly string $message_log;
	
	/**
	 *  @var string Main storage location
	 */
	private readonly string $storage_base;
	
	/**
	 *  @var array Expanded constant definitions
	 */
	private array $constants;
	
	/**
	 *  @var array Raw configuration settings
	 */
	private array $settings;
	
	/**
	 *  @var array Constant expanded configuration settings
	 */
	private array $expanded;
	
	/**
	 *  @var array Merged realm data
	 */
	private array $merged;
	
	/**
	 *  @var array Standalone default parameters
	 */
	private array $defaults;
	
	/**
	 *  Configuration constructor
	 *  
	 *  @param Logger	$logger		Event logger
	 *  @param Request	$request	Current user request
	 */
	public function __construct( 
		public readonly Logger	$logger,
		public readonly Request $request 
	) {
		$this->config_file	= 
			$this->core_path( 'CONFIG_FILE', 'config.json' );
		$this->message_log	= 
			$this->core_path( 'CONFIG_LOG', 'config_messages.log' );
		
		$this->storage_base	= @\realpath( Storage::base() );
	}
	
	public static function create( ?Container $container = null ) : static {
		$container	??= Container::instance();
		$logger		= $container->get( Logger::class );
		$request	= $container->get( Request::class );
		
		return new static( $logger, $request );
	}
	
	/**
	 *  Core file location builder
	 *  
	 *  @param string	$constant	Defined constant path
	 *  @param string	$name		File name
	 *  @param bool		$is_dir		Constant is a directory location, if true
	 *  @return string
	 */
	private function core_path(
		string	$constant, 
		string	$name, 
		bool	$is_dir		= false 
	) : string {
		$path	= 
		\defined( $constant ) 
			? \constant( $constant ) 
			: Storage::base() . $name;
		
		return $is_dir 
			? \rtrim( $path, '\\/' ) . \DIRECTORY_SEPARATOR 
			: $path;
	}
	
	/**
	 *  Check storage location sub-path
	 *  
	 *  @param string	$path	Storage location checker
	 *  @return bool		True if valid location within CONFIG_DIR
	 */
	public function store_valid( string $path ) : bool {
		return ( false !== $path ) && ( 0 === \strpos( $path, $this->storage_base ) );
	}
	
	/**
	 *  Global info writer
	 *  
	 *  @param string	$msg		Main content body
	 *  @param string	$label		Optional tag
	 *  @param string	$msg_file	Custom message file
	 */
	private function message(
		string	$msg,
		string	$label		= 'INFO',
		?string	$msg_file	= null
	) : void {
		$msg_file ??= $this->message_log;
		$this->logger->info( $msg, $label, $msg_file );
	}
	
	/**
	 *  Expand defined constants into configuration scope
	 *  
	 *  @param array	$config		Loaded configuration
	 *  @param bool		$reparse	Reload configuration settings, if true
	 *  @return array
	 */
	public function expand_constants( array $config, bool $reparse = false ) : array {
		if ( !isset( $this->constants ) || $reparse ) {
			$this->constants	??= [];
			$temp		= \get_defined_constants( true )['user'] ?? [];
			if ( empty( $temp ) ) { return $this->constants; };
			
			foreach ( $temp as $key => $value ) {
				$nkey = '{{' . $key . '}}';
				$this->constants[$nkey] = $value;
			}
		}
		
		\array_walk_recursive( $config, function( &$value ) {
			if ( !\is_string( $value ) ) { return; }
			$value = 
			\str_replace( 
				\array_keys( $this->constants ), 
				\array_values( $this->constants ), 
				$value
			);
		} );
		
		return $config;
	}
	
	/**
	 *  Load configuration JSON file
	 *  
	 *  @param string	$file	Location on disk
	 *  @return array
	 */
	public function load_json( string $file ) : array {
		if ( !\is_readable( $file ) ) {
			$this->message( "Config file is not readable: {$file}", 'ERROR' );
			
			throw new 
			\RuntimeException( "Config file is not readable." );
		}
		
		$raw	= \file_get_contents( $file );
		if ( false === $raw ) {
			$this->message( "Unable to read config file: {$file}", 'ERROR' );
			
			throw new 
			\RuntimeException( "Unable to read config file." );
		}
		
		if ( !\json_validate( $raw ) ) { // Since PHP 8.3
			$this->message( "Invalid JSON found in config file: {$file}", 'ERROR' );
			
			throw new 
			\RuntimeException( "Invalid JSON format" );
		}
		
		$config = \json_decode( $raw, true );
		if ( \json_last_error() !== \JSON_ERROR_NONE ) {
			$this->message( 
				"Invalid JSON found in config file: {$file} - " . 
					"JSON decode error [Code " . \json_last_error() . "]: " . 
					\json_last_error_msg(), 
				'ERROR' 
			);
			
			throw new 
			\RuntimeException( "Invalid JSON in config file" );
		}
		
		return $config;
	}
	
	/**
	 *  Generate backup config file name
	 *  
	 *  @return string
	 */
	private function backup_name() : string {
		return Storage::backup_path( $this->config_file );
	}
	
	/**
	 *  Create a configuration backup file
	 *  
	 *  @return bool		True on success
	 */
	private function backup() : bool {
		$bkp	= $this->backup_name();
		
		if ( !copy( $this->config_file, $bkp ) ) {
			$this->message( "Config backup failed: {$bkp}", 'ERROR' );
			
			throw new 
			\RuntimeException( "Config backup failed" );
		}
		
		return true;
	}
	
	/**
	 *  Write parsed configuration settings to config file
	 *  
	 *  @param string	$json		JSON formatted configuration settings
	 *  @return bool			True on success
	 */
	private function write( string $json ) : bool {
		return Storage::write_file( $this->config_file, $json );
	}
	
	/**
	 *  Save parsed or preloaded configuation settings
	 *  
	 *  @param array	$settings	New settings
	 *  @param string	$modified_by	Modification source, defaults to 'system'
	 *  @return bool			True on success
	 */
	private function save( 
		array	$settings	= null, 
		string	$modified_by	= 'system' 
	) : bool {
		$settings['_meta']	= [
			'last_saved'	=> date( 'c' ),
			'modified_by'	=> $modified_by
		];
		
		$json	= 
		\json_encode( $settings, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES );
		
		if ( false === $json ) {
			$this->message( 
				"Invalid JSON format [Code " . 
					\json_last_error() . "]: " . 
					\json_last_error_msg(), 
				'ERROR' 
			);
			
			throw new 
			\RuntimeException( "Invalid JSON format for settings" );
		}
		
		return $this->write( $json );
	}
	
	/**
	 *  Processed configuration settings
	 *  
	 *  @param array	$new_settings	Optional new settings to merge with existing ones
	 *  @return array
	 */
	public function parsed( ?array $new_settings = null ) : array {
		$this->settings		??= $this->load_json( $this->config_file );
		$this->expanded		??= $this->expand_constants( $this->settings, true );
		
		if ( null === $new_settings ) { return $this->expanded; }
	
		// Merge new settings
		$this->settings		= 
		\array_replace_recursive( $this->settings, $new_settings );
		
		// Save changes at shutdown
		\register_shutdown_function( function() {
			$user	= $this->request->user;
			
			$this->backup();
			$this->save( $this->settings, $user );
		} );
	
		// Expand changes
		$this->expanded	= $this->expand_constants( $this->settings, true );
		return $this->expanded;
	}
	
	/**
	 *  Helper to change a single configuration setting in the root config
	 *  
	 *  @param string	$key	Main configuration key
	 *  @param bool		$value	New replaement
	 */
	public function edit( string $key, mixed $value ) : void {
		$this->parsed( [ $key => $value ] );
	}
	
	/**
	 *  Config merging helper for overriding defaults with realm-specific settings
	 *  
	 *  @return array
	 */
	public function realm() : array {
		$config	= $this->parsed();
		if ( 
			!\is_array( $config['defaults'] ?? null ) ||	// Global settings
			!\is_array( $config['realms'] ?? null )		// Per-domain settings
		) {
			throw new 
			\RuntimeException( "Invalid config structure." );
		}
		
		// Detect current host
		$host	= \strtolower( $this->request->host );
		$realm	= [];
		
		// Match realm first
		foreach ( $config['realms'] ?? [] as $r ) {
			if ( !\is_array( $r ) ) { continue; }
			if (
				$r['domain'] === $host	|| 
				\in_array( $host, $r['alias'] ?? [], true ) 
			) {
				$realm = $r;
				break;
			}
		}
		
		$merged = \array_merge( $config['defaults'] ?? [], $realm ?? [] );
		return $merged;
	}
	
	/**
	 *  Config definition content-type filtering
	 *  
	 *  @param mixed	$value		Base configuration value
	 *  @param string	$type		Format data type
	 *  @param mixed	$filter		Optional filter
	 *  @return mixed
	 */
	private function value_format( mixed $value, string $type, $filter = null ) : mixed {
		if ( \is_array( $value ) ) {
			return Util::lines( $value, false, $filter );
		}
		
		return match( \strtolower( $type ) ) {
			'int', 'integer'	=> Sanitize::sint( ( string ) $value ),
			'bool', 'boolean'	=> Sanitize::sbool( ( string ) $value ),
			'lines'			=> ( function() use ( $value, $filter ) {
				$lines	= 
				\preg_split( 
					'/\s*\R\s*/', 
					trim( ( string ) $value ), 
					-1, 
					\PREG_SPLIT_NO_EMPTY 
				);
				
				return Util::lines( $lines, true, $filter );
			} )(),
			
			'json'			=> ( function() use ( $value ) {
				return \is_array( $value ) 
					? Util::json_udecode( $value )
					: Util::json_udecode( ( string ) $value );
			} )(),
			
			default			=> Sanitize::text( $value )
		};
	}
	
	/**
	 *  Get stored configuration settings or get default
	 *  
	 *  @param string	$key		Configuration setting name
	 *  @param mixed	$default	If not set, fallback value
	 *  @param string	$type		String, integer, json, or boolean
	 *  @param string	$filter		Optional parse function
	 *  @return mixed
	 */
	public function setting( 
		?string		$key		= null, 
				$default	= null, 
		string		$type		= 'string',
		string		$filter		= '' 
	) : mixed {
		$this->merged ??= $this->realm();
		
		// Fallback to defaults or send full config on empty key
		
		if ( null === $key ) { return $this->merged; }
		
		$value	= $this->merged[$key] ?? $default;
		return empty( $filter ) 
			? $value 
			: $this->value_format( $value, $type, $filter );
	}
	
	/**
	 *  Get all whitelisted extensions
	 *  
	 *  @param string	$group		Search category
	 *  @param array	$sent		Overridden list
	 *  @return array
	 */
	public function ext_groups( string $group = '', ?array $sent = null ) : array {
		// Default whitelist
		static $cs;
		$cs ??= $this->setting( 'static_ext', [], 'json' );
		
		// Extend whitelist
		$ext	=  
		empty( $sent ) 
			? $cs 
			: \array_merge( $cs, $sent );
		
		return empty( $group ) 
			? \array_unique( Util::trimmed_list( \implode( ',', $ext ), true ) ) 
			: \array_unique( Util::trimmed_list( $ext[$group] ?? '', true ) );
	}
	
	/**
	 *  Database configuration profile
	 *  
	 *  @param string $profile Database name
	 *  @param array $updates Override configuration presets
	 */
	public function edit_db_profile( string $profile, array $updates ) : void {
		$profiles = $this->setting( 'db_profiles', [], 'json' );
		if ( isset( $profiles[$profile] ) ) {
			$this->message(
				"Database profile {$profile} edited",
				'INFO'
			);
		} else {
			$this->message(
				"New database profile {$profile} created",
				'INFO'
			);
		}
		
		$profiles[$profile] = 
		\array_replace_recursive( $profiles[$profile] ?? [], $updates );
		
		$this->parsed( [ 'db_profiles' => $profiles ] );
	}
	
	/**
	 *  Default parameters from defined constants
	 *  
	 *  @param string	$param		Config alias
	 */
	public function defaults( string $param ) : ?string {
		static $dir;
		static $base;

		$base	??= Text::slash_path( PATH, true );
		$dir	??= 
		defined( 'PLUGIN_DIR' )
			? Text::slash_path( constant( 'PLUGIN_DIR' ), true )
			: $base . Text::slash_path( 'plugins', true );
			
		$this->defaults ??= [
			'plugin_dir'	=> \is_dir( $dir ) 
				? $dir 
				: $base, // PATH fallback
			
			'default_lang'	=>
			defined( 'DEFAULT_LANGUAGE' ) 
				? constant( 'DEFAULT_LANGUAGE' ) 
				: 'en-US',
			
			'default_tz'	=> 
			defined( 'DEFAULT_TIMEZONE' )
				? constant( 'DEFAULT_TIMEZONE' )
				: 'America\/New_York',
			
			'default_title'	=>
			defined( 'DEFAULT_PAGE_TITLE' )
				? constant( 'DEFAULT_PAGE_TITLE' )
				: 'My Site',
			
			'default_desc'	=>
			defined( 'DEFAULT_PAGE_SUB' )
				? constant( 'DEFAULT_PAGE_SUB' )
				: 'A Nice Place'
		];
		
		return match( \strtolower( $param ) ) {
			'plugin_dir'	=> 
				\is_dir( $this->defaults['plugin_dir'] ) 
					? $this->defaults['plugin_dir']
					: $base,
			
			'default_lang'	=> $this->defaults['default_lang'],
			'default_tz'	=> $this->defaults['default_tz'],
			'default_title'	=> $this->defaults['default_title'],
			'default_desc'	=> $this->defaults['default_desc'],
				
			default		=> null
		};
	}
	
	/**
	 *  Get timezone offset from currently configured timezone 
	 *  or default to 'America/New_York'
	 *  
	 *  @link https://www.php.net/manual/en/timezones.php
	 *  
	 *  @return int
	 */
	public function tz_offset() : int {
		static $ot;
		if ( isset( $ot ) ) { return $ot; }
		
		// Timezone from configuration
		$tz = $this->setting( 'timezone', $this->defaults( 'default_tz' ), 'str' );
		$dt = new \DateTime( 'now', new \DateTimeZone( 'UTC' ) );
		try {
			$dz = new \DateTimeZone( ( string ) $tz );
			$ot = $dz->getOffset( $dt );
			
		} catch( \Exception $e ) { // Default fallback
			$dz = new \DateTimeZone( $this->defaults( 'default_tz' ) );
			$ot = $dz->getOffset( $dt );
		}
		
		$ot = ( false === $ot ) ? 0 : $ot;
		return $ot;
	}
}


/**
 *  @class Language translation
 */
class Language extends Instance {
	
	/**
	 *  @var array Cached language translations
	 */
	private array $data;
	
	// Matching type, average matches / minute, character pattern
	public const DEFAULT_CHARSETS	= [
		[ 'words', 230, '/[\p{Latin}\p{Greek}\p{Cyrillic}]/u' ],
		[ 'words', 250, '/[\p{Arabic}\p{Hebrew}]/u' ],
		
		[ 'chars', 1000, '/[\p{Han}\p{Hiragana}\p{Katakana}]/u' ]
	];
	
	/**
	 *  Language constructor
	 *  
	 *  @param Config	$config	Configuration settings
	 *  @param Logger	$log	Event logger
	 */
	public function __construct( 
		public readonly Config	$config,
		public readonly Logger	$logger
	) {}
	
	public static function create( ?Container $container = null ) : static {
		$container	??= Container::instance();
		$logger		= $container->get( Logger::class );
		$config		= $container->get( Config::class );
		
		return new static( $config, $logger );
	}
	
	/**
	 *  Load default language and append language file definitions
	 *  
	 *  @return array
	 */
	private function preload() : array {
		$terms	= $this->config->setting( 'default_translation', [], 'json' );
		$lang	= $this->config->defaults( 'default_lang' );
		$file	= $this->config->load_json( $lang . '.json' );
		if ( !empty( $file ) ) {
			$terms	= 
			\array_merge_recursive( $terms, Util::json_udecode( $file ) );
			$this->logger->debug( "Language terms merged from translation file {$file}" );
		}
		
		return $terms;
	}
	
	/**
	 *  Load and process language file
	 *  
	 *  @param array	$sent	Custom language translations
	 *  @return array
	 */
	public function translate( ?array $sent = null ) : array {
		$this->data ??= $this->preload();
		if ( empty( $sent ) ) {
			return $this->data;
		}
		
		$this->data = \array_merge( $this->data, $sent );
		
		return $this->data;
	}
	
	/**
	 *  Get language specific terms
	 *  
	 *  @param string	$name		Language substitution label
	 *  @param string	$default	Default value if not given
	 *  @param array	$sent		Custom language translation
	 *  @return string
	 */
	public function term( string $name, string $default, ?array $sent = null ) {
		return $this->translate( $sent )[$name] ?? $default;
	}
	
	/**
	 *  Get translation file error message with fallback
	 *  
	 *  @param string	$name		Language substitution label
	 *  @param string	$default	Fallback value if not available
	 *  @param array	$sent		Custom language translation
	 *  @return string
	 */
	public function error( string $name, string $default, ?array $sent = null ) {
		return $this->translate( $sent )['errors'][$name] ?? $default;
	}
	
	/**
	 *  Scan template for language placeholders
	 *  
	 *  @param string	$tpl		Loaded template data
	 *  @param array	$sent		Custom language translation
	 *  @return string
	 */
	public function parse( string $tpl, ?array $sent = null ) : string {
		$tpl	= Util::prefix_replace( 'lang', $this->translate( $sent ), $tpl );
		
		// Change variable placeholders
		return \preg_replace( '/\s*__(\w+)__\s*/', ' {\1} ', $tpl );
	}
	
	/**
	 *  Find word or character count within a block of text
	 *  
	 *  @param string	$find	Raw text to match
	 *  @param string	$mode	Word splitting mode
	 *  @return int
	 */
	public function wordcount( string $find, string $mode = '' ) : int {
		// Select split type
		switch( $mode ) {
			case 'dist':
				// Words seprated by non-letters and non-punctuation
				$pat = '/[^\p{L}\p{P}]+/u';
				break;
				
			case 'chars':
				// All characters
				$pat = '//u';
				break;
				
			case 'words':
				// Split into words separated by non-letter/num chars
				$pat = '/[^\p{L}\p{N}\-_\']+/u';
				break;
	
			default:
				// Simplest split by various separators. E.G. Space
				$pat = '/[\p{Z}]+/u';
		}
		
		$c = \preg_split( $pat, $find, -1, \PREG_SPLIT_NO_EMPTY );
		return ( false === $c ) ? 0 : count( $c );
	}
	
	/**
	 *  Estimate reading time in minutes based on words/characters in a text block
	 *  
	 *  @param string	$text	Text input
	 *  @param array	$load	Language sets with read times
	 *  @return int
	 */
	public function read_time( string $text, ?array $load = null ) : int {
		$sets = 
		empty( $load )
			? static::DEFAULT_CHARSETS
			: \array_merge( static::DEFAULT_CHARSETS, $load );
		
		// Remove tags and trim
		$text	= Sanitize::bland( $text );
		if ( empty( $text ) ) { return 1; }
		
		// Default
		$speed	= 200;
		$set	= 'words';
		
		// Total characters
		$chars	= $this->wordcount( $text, 'chars' );
		
		// Previous character count
		$prev	= 0;
		
		// Guess language type based on search chars to total chars ratio
		foreach( $sets as $k => $v ) {
			if ( !preg_match( $v[2], $text ) ) {
				continue;
			}
			
			// Character set found
			$m = \preg_split( $v[2], $text );
			if ( false === $m ) {
				continue;
			}
			
			$c = count( $m );
			if ( !$c ) { continue; }
			
			// Current character ratio exceeds previous? Set new defaults
			if ( ( $c / $chars ) > ( $prev / $chars ) ) {
				$set	= $v[0];
				$speed	= $v[1];
				$prev	= $c;
			}
		}
		
		// Always send back at least 1 minute reading time
		$rt = ( int ) ceil( $this->wordcount( $text, $set ) / $speed );
		return ( $rt < 1 ) ? 1 : $rt;
	}
	
	/**
	 *  Process search pattern for full text searching
	 *  
	 *  @param string	$find	Sent search parameters
	 *  @return string
	 */
	public function search_phrase( string $find ) : string {
		// Remove tags and trim
		$find	= Sanitize::bland( $find );
		if ( empty( $find ) ) {
			return '';
		}
		
		// Search words including quoted terms
		if ( \preg_match_all( '/"(?:\\\\.|[^\\\\"])*"|\S+/', $find, $m ) ) {
			if ( empty( $m ) ) { return ''; }
			$fdata	= \array_unique( $m[0] ?? [] );
		} else { return ''; }
		
		if ( empty( $fdata ) ) { return ''; }
		
		// Limit maximum number of unique words to search
		$sc	= $this->config->setting( 'max_search_words', 10, 'int' );
		if ( count( $fdata ) > $sc ) {
			$fdata = \array_slice( $fdata, 0, $sc );
		}
		
		// TODO: Move to language-agnostic patterns
		
		// Insert ' OR ' for multiple terms
		$find	= \implode( ' OR ', $fdata );
		
		// Remove conflicting/duplicate params
		$find	= 
		\preg_replace( '/\b(AND|OR|NEAR|NOT)(?:\s\1)+/iu', 'OR', $find );
		
		$find	= \preg_replace( '/\bOR NEAR/iu', 'NEAR', $find );
		$find	= \preg_replace( '/\bNEAR OR/iu', 'NEAR', $find );
		$find	= \preg_replace( '/\bOR AND/iu', 'AND', $find );
		$find	= \preg_replace( '/\bAND OR/iu', 'AND', $find );
		$find	= \preg_replace( '/\bOR NOT/iu', 'NOT', $find );
		$find	= \preg_replace( '/\bNOT OR/iu', 'NOT', $find );
		
		$find	= 
		\preg_replace( '/\b(AND|OR|NEAR|NOT)(?:\s\1)+/iu', 'OR', $find );
		
		// Return with keywords removed from beginning and end
		return 
		\preg_replace( 
			'/^(AND|OR|NEAR|NOT)(.*)(AND|OR|NEAR|NOT)$/ius', 
			'$2', \trim( $find )
		);
	}
	
	/**
	 *  Get common words in text for searching
	 *  
	 *  @param array|string	$lines		Content to process
	 *  @param bool		$as_array	Returns as an array if true
	 *  @return mixed
	 */
	public function filter_common_words( array|string $lines, bool $as_array = true ) {
		static $stop;
		
		// Exclude some English stop words
		static $default	= [
			'a', 'about', 'able', 'above', 'act', 'after', 'again', 
			'against', 'ago', 'all', 'also', 'am', 'an', 'and', 'any', 
			'apart', 'are', 'aren\'t', 'as', 'as', 'at', 'away', 
			'be', 'because', 'been', 'before', 'being', 'besides', 
			'beside', 'below', 'between', 'beyond', 'both', 'but', 
			'by', 'can', 'can\'t', 'cannot', 'could', 'couldn\'t', 
			'did', 'didn\'t', 'do', 'does', 'doesn\'t', 'doing', 
			'don\'t', 'down', 'during', 'each', 'few', 'for', 'from', 
			'further', 'had', 'hadn\'t', 'has', 'hasn\'t', 'have', 
			'haven\'t', 'having', 'he', 'he\'d', 'he\'ll', 'he\'s', 
			'her', 'here', 'here\'s', 'hers', 'herself', 'hi', 'him', 
			'himself', 'his', 'how', 'how\'s', 'i', 'i\'d', 'i\'ll', 
			'i\'m', 'i\'ve', 'ie', 'if', 'in', 'into', 'is', 'isn\'t', 
			'it', 'it\'s', 'its', 'itself', 'let\'s', 'like', 'j', 'k', 
			'km', 'kg', 'last', 'late', 'later', 'latter', 'may', 'maybe', 
			'me', 'more', 'most', 'mustn\'t', 'my', 'myself', 'no', 
			'nor', 'not', 'of', 'off', 'ok', 'on', 'once', 'only', 
			'or', 'other', 'ought', 'our', 'ours', 'ourselves', 
			'out', 'over', 'own', 'same', 'shan\'t', 'she', 'she\'d', 
			'she\'ll', 'she\'s', 'should', 'shouldn\'t', 'so', 
			'some', 'soon', 'such', 'than', 'that', 'that\'s', 'the', 
			'their', 'theirs', 'them', 'themselves', 'then', 'there', 
			'there\'s', 'these', 'they', 'they\'d', 'they\'ll', 
			'they\'re', 'they\'ve', 'this', 'those', 'through', 'to', 
			'too', 'under', 'until', 'up', 'very', 'was', 'wasn\'t', 
			'we', 'we\'d', 'well', 'we\'ll', 'we\'re', 'we\'ve', 
			'were', 'weren\'t', 'will', 'what', 'what\'s', 'when', 
			'when\'s', 'where', 'where\'s', 'which', 'while', 'who', 
			'who\'s', 'whom', 'why', 'why\'s', 'with', 'won\'t', 
			'would', 'wouldn\'t', 'yet', 'yes', 'you', 'you\'d', 
			'you\'ll', 'you\'re', 'you\'ve', 'your', 'yours', 
			'yourself', 'yourselves'
		];
		
		// Configured stop words
		$stop	??= $this->config->setting( 'stop_words', $default, 'array' );
		if ( empty( $stop ) ) { $stop = $default; }
		
		// Make lines into a continous series of words
		$text	= 
		\is_array( $lines )
			? Text::lowercase( \implode( ' ', $lines ) )
			: Text::lowercase( $lines );
		
		// str_word_count alternative for unicode
		$words	= \preg_split( '/[^\p{L}\p{N}\']+/u', $text );
		
		// Take out stop words
		$words	= \array_diff( $words, $stop );
		
		// Most frequently used words
		$fr	= \array_count_values( $words );
		\arsort( $fr );
		
		$words	= \array_unique( \array_keys( $fr ) );
		
		return $as_array ? $words : \implode( ' ', $words );
	}
}


/**
 *  @class Metadata attribute for plugins, templates, custom hooks etc...
 */
#[Attribute( Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE )]
class Info {
	/**
	 *  Most all of this is optional, but recommended
	 *  
	 *  @param string	$name		Usually, the plugin or theme name
	 *  @param string	$author		Creator information or copyright
	 *  @param string	$version	Notation compatible with PHP's version_compare()
	 *  @param string	$description	Detailed information on what this does
	 *  @param string	$license	MIT, BSD, ISC, GPL etc...
	 *  @param string	$category	What type of 'thing' this is: plugins, modules, themes etc...
	 *  @param string	$website	Author homepage
	 *  @param string	$update_url	Auto-update checking URL (future use)
	 *  @param array	$fields		Custom information E.G. asset_dir, data_dir etc...
	 */
	public function __construct(
		public readonly	?string		$name		= null,
		public readonly	?string		$author		= null,
		public readonly	?string		$version	= null,
		public readonly	?string		$description	= null,
		public readonly	?string		$license	= null,
		public readonly	?string		$category	= null,
		public readonly	?string		$website	= null,
		public readonly	?string		$update_url	= null,
		public readonly	?array		$fields		= []
	) {}
}

/**
 *  @class Third party class and information file finder
 */
final class Finder {
	/**
	 *  @var array<string, mixed> Running directory cache
	 */
	private static array $cache	= [];
	
	/**
	 *  Relative path checking to ensure starting with PATH
	 *  
	 *  @param string	$path		Sent folder path
	 *  @return bool
	 */
	private static function base_valid( string $path ) : bool {
		static $root;
		$root	??= @\realpath( Environment::root_dir() );
		
		$path	= Sanitize::path_traversal( $path );
		
		if ( empty( $path ) ) { return false; }
		return \str_starts_with( $path, $root );
	}
	
	/**
	 *  Special file metadata field helper
	 *  
	 *  @param string	$fname		File name
	 *  @return array|null
	 */
	private static function metatype( string $fname ) : ?array {
		return match( \strtolower( $fname ) ) {
			'plugin.info'	=> [
				'plugin'	=> 'Plugin',
				'author'	=> 'Author',
				'version'	=> 'Version',
				'description'	=> 'Description',
				'license'	=> 'License',
				'website'	=> 'Website',
				'requires'	=> 'Requires',
				'category'	=> 'Category'
			],
			'theme.info'	=> [
				'theme'		=> 'Theme',
				'author'	=> 'Author',
				'version'	=> 'Version',
				'description'	=> 'Description',
				'license'	=> 'License',
				'website'	=> 'Website',
				'colors'	=> 'Colors',
				'layout'	=> 'Layout'
			],
			// TODO:
			/*
			'module.info'	=> [
				'module'	=> 'Module',
				'author'	=> 'Author',
				'version'	=> 'Version',
				'description'	=> 'Description',
				'license'	=> 'License',
				'website'	=> 'Website',
				'requires'	=> 'Requires',
				'provides'	=> 'Provides',
				'priority'	=> 'Priority'
			],
			 */
			// Everything else
			default		=> [
				'author'	=> 'Author',
				'version'	=> 'Version',
				'description'	=> 'Description',
				'license'	=> 'License',
				'website'	=> 'Website'
			]
		};
	}
	
	/**
	 *  Process metadata fields from information file
	 *  
	 *  @param string	$src		File source
	 *  @param array	$fields		Relevant field keys and their labels
	 *  @return array
	 */
	private static function metafields( string $src, ?array $fields = null ) : array {
		if ( empty( $fields ) ) { return []; } // Nothing to search
		
		$meta = [];
		if ( \preg_match( '/\/\*([\s\S]*?)\*\//', $src, $block ) ) {
			$header = $block[1];
			
			foreach ( $fields as $field => $label ) {
				// TODO: Better field searching regex
				$pattern = '/^' . \preg_quote( $label, '/' ) . ':\s*(.+)$/mi';
				if ( \preg_match( $pattern, $header, $m ) ) {
					$meta[$field] = \trim( $m[1] );
				}
			}
		}
		
		return $meta;
	}
	
	/**
	 *  Reflection based detail load
	 *  
	 *  @param string	$file		Path on disk
	 *  @return array|null
	 */
	private static function autoload( string $file ) : ?array {
		$src	= @\file_get_contents( $file );
		if ( empty( $src ) ) { return null; }
		
		$class	= null;
		$fields	= null;
		
		// Try to start with a fully qualified namespace
		if ( \preg_match( '/namespace\s+(.+?);/', $src, $ns ) ) { 
			if ( \preg_match( '/class\s+(\w+)/', $src, $cls ) ) { 
				$class = $ns[1] . '\\' . $cls[1];
				
				// TODO: Class prefix whitelist prefilter
				if ( \class_exists( $class ) ) { 
					$ref	= new \ReflectionClass( $class );
					$attr	= $ref->getAttributes( Info::class );
					
					if ( $attr ) {
						$fields	= ( array ) $attr[0]->newInstance();
					}
				
				} else { $class	= null; }
			}
		}
		
		$meta	= 
		( null === $class ) // Not a class? Try from custom info file
			? static::metafields( $src, static::metatype( \basename( $file ) ) )
			: $fields;
		
		return [ 'class' => $class, 'meta' => $meta ?? [] ];
	}
	
	/**
	 *  Main class finder
	 *  
	 *  @param string	$base		Item search directory
	 *  @param string	$fname		Optional, specific, information file
	 *  @return array
	 */
	public static function in( string $base, ?string $fname = null ) : array {
		if ( !static::base_valid( $base ) ) {
			throw new 
			\RuntimeException( "Invalid base directory for Finder {$base}" );
		}
		
		// Try from cache
		if ( !defined( 'DEBUG_MODE' ) && isset( static::$cache[$base] ) ) { 
			return static::$cache[$base]; 
		}
		
		$iterator	= Storage::files_as_iterator( $base );
		if ( null === $iterator ) { 
			static::$cache[$base] = [];
			return []; 
		}
		
		$filter		= 
		new \CallbackFilterIterator(
			$iterator,
			fn( $finfo ) => 
				$finfo->isFile()	&& 
				$finfo->getSize() > 0	&& 
				( ( null === $fname ) // Any PHP or from specific file match
					? 0 === \strcasecmp( 'php', $finfo->getExtension() )
					: 0 === \strcasecmp( $fname, $finfo->getFilename() )
				)
		);
		
		$files		= [];
		
		foreach ( $filter as $file ) {
			$info	= static::autoload( $file->getRealPath() );
			if ( null === $info ) { continue; }
			
			$files[] = $info;
		}
		
		static::$cache[$base] = $files;
		return $files;
	}
}


/**
 *  @class Main hook attribute
 */
#[Attribute( Attribute::TARGET_FUNCTION | Attribute::IS_REPEATABLE )]
class Hook {
	/**
	 *  Hook constructor
	 *  
	 *  @param array|string	$name		Event name
	 *  @param int		$priority	Execution order, higher > earlier
	 */
	public function __construct(
		public readonly	array|string	$name,
		public		int		$priority = 0
	) {}
}

/**
 *  @class Discovery wrapper for hooks
 */
#[Attribute( Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE )]
class HookContainer { public function __construct() {} }

/**
 *  @class Templated wrapper helper
 *  @example 
 *  #[Hook('before_main')]
 *  public function before_main( string $event, HookResult $result, array $args ) : HookResult {
 *  	return $result->with_html( '<h1 class="title">Page Title</h1>' );
 *  }
 */
class HookResult {
	/**
	 *  @var array Partial, appended, HTML content
	 */
	private array	$fragments	= [];
	
	/**
	 *  @var array Hook section HTML blocks
	 */
	private array	$blocks		= [];
	
	/**
	 *  Hook output result
	 *  
	 *  @param string	$template	Optional template data with data formatting
	 *  @param string	$html		Optional direct HTML output content
	 *  @param array	$data		Processed field data to feed template
	 *  @param array	$meta		Information about the output result
	 *  @param array	$errors		Running compilation of hook execution errors
	 */
	public function __construct(
		public ?string	$template	= null,
		public ?string	$html		= null,
		public array	$data		= [],
		public array	$meta		= [],
		public array	$errors		= []
	) {}
	
	/**
	 *  Templated execution result render helper
	 *  
	 *  @param Template	$engine		Optional new template instance
	 *  @return self
	 */
	public function render_in_place( ?Template $engine = null ) : self {
		if ( null === $this->template ) { return $this; }
		$engine		??= 
		Container::instance()->get( Template::class );
		
		$this->html	= 
		$engine->render( $this->template, $this->data );
		
		return $this;
	}
	
	public function render( ?Template $engine = null ) : self {
		$clone		= clone $this;
		return $clone->render_in_place( $engine );
	}
	
	/**
	 *  Replace HTML with direct values
	 *  
	 *  @param string	$html		Replacement
	 *  @return self
	 */
	public function with_html( string $html ) : self {
		$clone			= clone $this;
		$clone->html		= $html;
		return $clone;
	}
	
	/**
	 *  Replace HTML with template parsed output
	 *  
	 *  @param string	$template	Block template data with placeholders
	 *  @return self
	 */
	public function with_template( string $template ) : self {
		$clone			= clone $this;
		$clone->template	= $template;
		return $clone->render_in_place();
	}
	
	/**
	 *  Add to processed cumulative hook data for subsequent calls
	 *  
	 *  @param array	$data		Hook information
	 *  @return self
	 */
	public function with_data( array $data ) : self {
		$clone			= clone $this;
		$clone->data		= $data;
		return $clone;
	}
	
	/**
	 *  Add new direct HTML values before current HTML
	 *  
	 *  @param string	$html		Prepend values
	 *  @return self
	 */
	public function prepend_html( string $html ) : self {
		$clone			= clone $this;
		$clone->html		= $html . ( $this->html ?? '' );
		return $clone;
	}
	
	/**
	 *  Add new direct HTML values after current HTML
	 *  
	 *  @param string	$html		Suffix values
	 *  @return self
	 */
	public function append_html( string $html ) : self {
		$clone			= clone $this;
		$clone->html		= ( $this->html ?? '' ) . $html;
		return $clone;
	}
	
	/**
	 *  Get current cumulative HTML
	 *  
	 *  @return string
	 */
	public function get_html() : string {
		return $this->html ?? '';
	}
	
	/**
	 *  Add metadata to result context
	 *  
	 *  @param array	$meta		Execution detail during hook run
	 *  @return self
	 */
	public function add_meta( array $meta ) : self {
		$clone			= clone $this;
		$clone->meta		= \array_merge( $this->meta, $meta );
		return $clone;
	}
	
	/**
	 *  Add hook context data to result
	 *  
	 *  @param array	$data		Trickle down data to subsequent hooks/handlers
	 *  @return self
	 */
	public function add_data( array $data ) : self {
		$clone			= clone $this;
		$clone->data		= \array_merge( $this->data, $data );
		return $clone;
	}
	
	public function add_fragment( string $html ) : self {
		$clone			= clone $this;
		$clone->fragments[]	= $html;
			return $clone;
	}
	
	public function add_block( string $name, string $html ) : self {
		$clone			= clone $this;
		$clone->blocks[$name][]	= $html;
		return $clone;
	}
	
	public function add_error( string $msg ) : self {
		$clone			= clone $this;
		$clone->errors[]	= $msg;
		return $clone;
	}
	
	public function has_blocks() : bool {
		return ( bool ) count( $this->blocks );
	}
	
	public function has_block( string $name ) : bool {
		return !empty( $this->blocks[$name] );
	}
	
	public function blocks( ?string $name = null ) : array {
		return ( null === $name ) 
			? $this->blocks
			: $this->blocks[$name] ?? [];
	}
	
	public function fragments() : array {
		return $this->fragments;
	}
	
	public function merge( self $stage ) : self {
		$clone			= clone $this;
		$clone->html		= ( null !== $stage->html ) ? $stage->html : $this->html;
		$clone->template	= $stage->template ?? $this->template;
		$clone->data		= \array_merge( $this->data, $stage->data );
		$clone->meta		= \array_merge( $this->meta, $stage->meta );
		$clone->fragments	= \array_merge( $this->fragments, $stage->fragments );
		$clone->errors		= \array_merge( $this->errors, $stage->errors );
		
		foreach ( $stage->blocks as $name => $block ) {
			$clone->blocks[$name] = \array_merge( $this->blocks[$name] ?? [], $block );
		}
		
		return $clone;
	}
}

/** 
 *  @class Hook handling container for callable with unique name and priority
 */
class HookHandler {
	/**
	 * 
	 *  @param string	$name		Event name in full string or partial event.*
	 *  @param object	$instance	Handler class instance
	 *  @param string	$method		Callable handler
	 *  @param int		$priority	Hook execution priority, defaults to 0
	 */
	public function __construct(
		public readonly	string	$name,
		public readonly	object	$instance,
		public readonly	string	$method,
		public		int	$priority	= 0
	) {}
	
	/**
	 *  Hook execution
	 *  
	 *  @param string	$event		Hook name (grouped or single)
	 *  @param array	$args		Singular execution arguments for this hook
	 */
	public function call( string $event, HookResult $result, array $args ) : HookResult {
		return $this->instance->{$this->method}( $event, $result, $args );
	}
}

/**
 *  @class Consolidated hook system with execution priority and cumulative stored output
 */
class HookRegistry {
	
	/**
	 *  Registry constructor
	 *  
	 *  @param array	$handlers	Running hook methods
	 *  @param array	$output		Collected output from prior executions
	 */
	public function __construct(
		private		array		$handlers	= [],
		private		array		$output		= []
	) {}
	
	/**
	 *  Adding new hook
	 */
	public function add( HookHandler $hook ) : void {
		$name = \strtolower( $hook->name );
		$this->handlers[$name][] = $hook;
	}
	
	/**
	 *  Search hooks by full or partial name
	 *  
	 *  @return array
	 */
	public function get( string $name ) : array {
		$name	= \strtolower( $name );
		$found	= [];
		
		foreach ( $this->handlers as $group => $hooks ) {
			// Exact match?
			if ( $group === $name ) {
				$found = \array_merge( $found, $hooks );
				continue;
			}
			
			// No wildcard? Move on
			if ( !\str_contains( $group, '*' ) ) { continue; }
			
			// Clean pattern for matching everything else
			$pattern	= 
			'/^' . \str_replace( '\*', '.*', \preg_quote( $group, '/' ) ) . '$/';
			
			if ( \preg_match( $pattern, $name ) ) {
				$found = \array_merge( $found, $hooks );
			}
		}
		
		// Reorder hooks by priority
		\usort( $found, fn( $a, $b ) => $b->priority <=> $a->priority );
		return $found;
	}
	
	/**
	 *  Execute hook and return mutated output
	 *  
	 *  @param string	$name		Hook event name
	 *  @param bool		$is_cached	Cache the result in output
	 *  @param array 	$args		Execution arguments/parameters
	 *  @return HookResult
	 */
	public function run( 
		string	$name, 
		bool	$is_cached	= false, 
		array	$args		= [] 
	) : HookResult {
		$name	= \strtolower( $name );
		$hooks	= $this->get( $name );
		$result	= new HookResult();
		
		foreach ( $hooks as $hook ) {
			// Call and mutate results
			$stage = $hook->call( $name, $result, $args ) ?: null;
			
			// Merge with previous results
			if ( null !== $stage && $stage instanceof HookResult ) {
				$result	= $result->merge( $stage );
				$result	= $result->render();
				
				$html	= $result->get_html();
				
				// Append fragments
				foreach ( $result->fragments() as $frag ) {
					$html .= $frag;
				}
				
				// Update running HTML
				$result = $result->with_html( $html );
			}
		}
		
		// Collected results
		if ( $is_cached ) { $this->output[$name] = $result; }
		
		if ( $is_cached && isset( $this->output[$name] ) ) {
			return $this->output[$name];
		}
		return $result;
	}
	
	/**
	 *  Get execution result
	 *  
	 *  @return mixed
	 */
	public function values( string $name ) : mixed {
		return $this->output[ \strtolower( $name ) ] ?? [];
	}
	
	/**
	 *  Clear results
	 */
	public function clear( string $name ) : void {
		unset( $this->output[ \strtolower( $name ) ] );
	}
}

/**
 *  @class Hook discovery and loading
 */
class HookLoader {
	/**
	 *  @var array<string> Ignored classnames
	 */
	private	array	$skipped	= [];
	
	/**
	 *  @var array<string> Already loaded hooks
	 */
	private array	$classes	= [];
	
	public function __construct( private HookRegistry $registry ) {}
	
	/**
	 *  Scan for hooks in class methods by reflection
	 *  
	 *  @param ReflectionClass	$class	Currently observing class
	 */
	public function from_ref_class( \ReflectionClass $ref ) : void {
		$instance	= Container::instance()->get( $ref->getName() );
		
		foreach ( $ref->getMethods() as $method ) {
			foreach ( $method->getAttributes( Hook::class ) as $attr ) {
				$meta	= $attr->newInstance();
				foreach ( ( array ) $meta->name as $event ) {
					$this->registry->add(
						new HookHandler(
							name		: $meta->name,
							instance	: $instance,
							method		: $method->getName(),
							priority	: $meta->priority
						)
					);
				}
			}
		}
	}
	
	/**
	 *  Process hook containers and append handlers
	 *  
	 *  @param string	$class		Instance name (static::class)
	 */
	private function parse( string $class ) : void {
		if ( 
			isset( $this->classes[$class] ) || 
			isset( $this->skipped[$class] )
		) { return; }
		
		if ( !\class_exists( $class ) ) { 
			$this->skipped[$class] = true; 
			return;
		}
		
		$ref			= new \ReflectionClass( $class );
		if ( 
			$ref->isAbstract()		|| 
			$ref->isInternal()		|| 
			!$ref->getAttributes( HookContainer::class ) 
		) { 
			$this->skipped[$class] = true;
			return; 
		}
		
		$this->classes[$class]	= true;
		
		// Scan for hooks
		$this->from_ref_class( $ref );
	}
	
	/**
	 *  Load events and hooks from current script, optionally other folders
	 *  
	 *  @param bool		$explore	Branch into other folders, defaults to false
	 */
	public function autoload( bool $explore = false ) : void {
		// Preload local hooks
		foreach ( \get_declared_classes() as $class ) {
			$this->parse( $class );
		}
		
		// Skip moving out to other locations for now
		if ( !$explore ) { return; }
		
		$path	= Text::slash_path( PATH, true );
		// TODO: Make this configurable
		$dirs	= [
			'app',
			'modules',
			'plugins',
			'themes'
		];
		
		foreach ( $dirs as $dir ) {
			$file	= \rtrim( 's', $dir ) . '.info';
			$found	= Finder::in( $path . $dir, $file );
			foreach ( $found as $info ) {
				$class			= $info['class'];
				if ( !$class ) { continue; }
				
				$this->parse( $class );
			}
		}
	}
}

/**
 *  @class Wrapping pipeline for content hooks
 */
class HookPipeline {
	
	/**
	 *  New pipeline with component/content block wrapper
	 *  
	 *  @param HookRegistry		$registry	Event hook container
	 *  @param Language		$language	Placeholder replacement language and region
	 *  @param Template		$template	Rendering component
	 *  @param bool			$is_cached	Output from this pipeline won't be re-rendered
	 */
	public function __construct( 
		private HookRegistry	$registry,
		private Language	$language,
		private Template	$template,
		public readonly bool	$is_cached	= false
	) {}
	
	/**
	 *  Wrap component region in 'before' and 'after' event hooks and their output
	 *  
	 *  @param string	$before		Before template parsing event
	 *  @param string	$after		After template parsing event
	 *  @param string	$template	Base component template
	 *  @param array	$input		Raw component data
	 *  @param bool		$full		Render full regions
	 *  @return string
	 */
	public function wrap(
		string	$before,
		string	$after,
		string	$template	= '',
		array	$input		= [],
		bool	$full		= false
	) : string {
		// Call "before" event hook
		$bout		= 
		$this->registry->run( $before, $this->is_cached, [
			'data'		=> $input,
			'template'	=> $template,
			'full'		=> $full
		] );
		
		// Optional template override
		$render_tpl	= $bout->template ?? $template;
		
		// Main render
		$main_html	= 
		$this->template->render(
			$render_tpl,
			$input,
			$full
		);
		
		$result		= ( new HookResult() )->with_html( $main_html );
		
		// Call "after" event hook
		$aout		= 
		$this->registry->run( $after, $this->is_cached, [
			'data'		=> $input,	// Raw component data
			'before'	=> $before,	// Event called before
			'html'		=> $main_html,	// Current HTML
			'full'		=> $full,	// Full region render
			'template'	=> $render_tpl	// New or previously replaced
		] );
		
		// Merge before, current, and after
		$out		= $bout->merge( $result )->merge( $aout );
		$out_html	= $out->get_html();
		
		foreach( $out->fragments() as $frag ) {
			$out_html .= $frag;
		}
		
		// Send any replaced or already processed hook output
		// TODO: Use language and translation
		return $out_html;
	}
}

/**
 *  @class End of execution scheduler
 *  @exmaple 
 *  $registry = new HookRegistry();
 *  $shutdown = new HookShutdown( $registry );
 *  register_shutdown_function( [ $shutdown, 'run' ] );
 */
class HookShutdown {
	/**
	 *  @var array<callable, array> Collection of functions to execute after content sent
	 */
	private array $tasks = [];
	
	public function __construct(
		private HookRegistry $registry
	) {}
	
	public function register( callable $task, mixed $args = null ) : void {
		$this->tasks[] = [ $task, $args ];
	}
	
	public function run() : void {
		$sess_id = \session_id() ?: '';
		
		// Cleanup any session data
		if ( \session_status() === PHP_SESSION_ACTIVE ) {
			\session_write_close();
		}
		
		// Fire shutdown hooks
		$this->registry->run( 'shutdown', false, [
			'time'		=> \microtime( true ),
			'memory'	=> \memory_get_usage(),
			'peak'		=> \memory_get_peak_usage(),
			'session'	=> $sess_id,
		] );
		
		$err	= [];
		
		// Deferred tasks
		foreach ( $this->tasks as [ $task, $args ] ) {
			try {
				match( true ) {
					\is_array( $args )	=> $task( ...$args ),
					( null !== $args )	=> $task( $args ),
					default			=> $task()
				};
			} catch( \Throwable $e ) {
				$err[] = $e->getMessage();
			}
		}
		
		if ( !empty( $err ) ) {
			\error_log( "[Shutdown]\n" . \implode( "\n", $err ) );
		}
	}
}


/**
 *  @class Templates and rendering
 */
class Template extends Instance {
	
	/**
	 *  @var array Interpolated template cache
	 */
	private array $cache;
	
	/**
	 *  @var array Active placeholder patterns
	 */
	private array $patterns;
	
	/**
	 *  @var array Placeholder default css classes
	 */
	private array $classes;
	
	public const PRESET_PATTERNS	= [
		'loop'		=> 
		'/\{loop:(?P<label>\w+)(?:\s+as\s+(?P<alias>\w+))?\}'
		. '(?P<content>.*?)\{endloop\}/si',
		
		'ifelse'	=> 
		'/\{if:(?P<condition>.*?)\}(?P<if_content>.*?)'
		. '(?:\{elseif:(?P<elseif_condition>.*?)\}(?P<elseif_content>.*?))?'
		. '(?:\{else\}(?P<else_content>.*?))?\{endif\}/si',
		
		'logic'		=> 
		'/(?P<variable>[\w\.\-]+)\s*(?P<operator>===|!==|==|!=|>=|<=|>|<|in|contains)'
			. '\s*(?P<value>"[^"]*"|\'[^\']*\'|\S+)/i',
		
		'block'		=> '/\{\{#(\w+)\}\}(.*?)\{\{\/\1\}\}/si',
		
		'args'		=> 
		'/\s*([\w\-]+)\s*=\s*("([^"]*)"|\'([^\']*)\'|([^,\s]+))\s*/',
		
		'incexists'	=> '/\{include:(?<key>[\w\-.\/]+)(?:\|[^}]+)?\}/i',
		'include'	=> 
		'/\{include:(?<inc_file>(?:\./)?(?:[\w\-]+\/)*[\w\-.]+)' 
		. '(?:\|(?<params>[^}]+))?\}/i',
		
		'hook'		=> '/\{hook:(?<name>[\w\.\-\_]+)(?:\((?<args>[^}]*)\))?\}/i',
		'hookblock'	=> 
		'/\{hook:(?<name>[\w\.\-\_]+)(?:\((?<args>[^}]*)\))?\}(?<content>.*?)\{endhook\}/si',
	];
	
	/**
	 *  Main template constructor
	 *  
	 *  @param Logger		$logger		Event logger
	 *  @param HookRegistry		$registery	Main hook system for template-based callables
	 *  @param Language		$language	Translations and placeholders
	 *  @param array		$extend		Extended template placeholder patterns
	 */
	public function __construct( 
		private readonly	Logger		$logger,
		private	readonly	HookRegistry	$registry, 
		private readonly	Language	$lang,
		private 		array		$extend		= []
	) {
		$this->patterns	= \array_merge( static::PRESET_PATTERNS, $extend );
		$this->classes	= $this->template_classes();
	}
	
	public static function create(
		?Container	$container	= null,
		?array		$extend		= null
	) : static {
		$container	??= Container::instance();
		$logger		= $container->get( Logger::class );
		$registry	= $container->get( HookRegistry::class );
		$lang		= $container->get( Language::class );
		$extend		??= [];
		
		return new static( $logger, $registry, $extend );
	}
	
	/**
	 *  Class placeholder to default class name helper
	 *  
	 *  @param array	$classes	Sent class replacements
	 *  @param array	$keys		Class placeholder keys
	 *  @return array
	 */
	public static function extract_classes( array $classes, array $keys ) : array {
		$out	= [];
		foreach ( $keys as $key ) {
			$out[$key]	= $classes[$key] ?? '';
		}
		return $out;
	}
	
	/**
	 *  Core template processing expressions
	 *  
	 *  @param string	$key		Match pattern key
	 *  @param array	$extend		Optional extended patterns
	 *  @return array|string
	 */
	private function patterns( ?string $key = null, ?array $extend = null ) : string|array {
		if ( !empty( $extend ) ) {
			$this->patterns = \array_merge( $this->patterns, $extend );
		}
		
		return ( null === $key ) 
			? $this->patterns 
			: ( $this->patterns[$key] ?? '' );
	}
	
	/**
	 *  Parse template tag optional arguments
	 *  
	 *  @param string	$str	Target phrase
	 *  @return array
	 */
	private function parse_tag_args( string $str ) : array {
		$args = [];
		
		\preg_match_all( $this->patterns( 'args' ) , $str, $m, \PREG_SET_ORDER );
		foreach ( $m as $row ) {
			$key		= trim( $row[1] );
			$value		= 
			$row[3] !== '' 
				? $row[3] 
				: ( $row[4] !== '' ? $row[4] : $row[5] );
			
			$args[$key] = \trim( $value, "\"'"  );
		}
		return $args;
	}
	
	/**
	 *  Scan a template for nodes of type and parse parameters
	 *  
	 *  @param string	$template	Loaded template to scan
	 *  @return array			Parsed type parameters
	 *  
	 *  @example {{node_type.blog(is_featured=true,limit=4)}}
	 *  {{node_type.topic(is_featured=true,limit=4,sort=created_at,direction=DESC)}}
	 *  {{node_type.post(is_hero=true,limit=1)}}
	 */
	private function node_tags( string $template ) : array {
		\preg_match_all(
			'/{node_type\.(\w+)\(([^}]*)\)}/', 
			$template, $matches, \PREG_SET_ORDER 
		);
		$tags = [];
		
		foreach ( $matches as $match ) {
			$tags[] = [
				'full'		=> $match[0],
				'type'		=> $match[1],
				'params'	=> $this->parse_tag_args( $match[2] )
			];
		}
		
		return $tags;
	}
	
	/**
	 *  Template resolving handler helper
	 *  
	 *  @param string	$type		Resolver type label
	 *  @param array	$resolvers	List of type-keyed registered resolvers
	 *  @return mixed			Resolved callable or null
	 */
	public function resolver( string $type, array $resolvers ) : ?callable {
		if ( \is_callable( $resolvers[$type] ?? null ) ) {
			return $resolvers[$type];
		}
		
		if ( \is_callable( $resolvers['default'] ?? null ) ) {
			return $resolvers['default'];
		}
		
		return null;
	}
	
	/**
	 *  Match node type to registered resolver
	 *  
	 *  @param string	$template	Raw template data
	 *  @param array	$resolvers	List of type-keyed registered resolvers
	 *  @param array	$context	Data payload context
	 *  @return string
	 */
	public function resolve_nodes( 
		string	$template, 
		array	$resolvers, 
		array	$context	= [] 
	) : string {
		
		$tags	= $this->node_tags( $template );
		foreach ( $tags as $tag ) {
			$type		= $tag['type'];
			$params		= $tag['params'];
			$full		= $tag['full'];
			
			$resolver	= $this->resolver( $type, $resolvers );
			$params['context'] = $context;
			
			if ( !$resolver ) {
				$this->logger->warn( "No resolver found for node type: {$type}" );
				
				// Swap placeholder with error message
				$content	= 
				"<!-- Unknown node type: {$type} -->";
				
			} else {
				try {
					$content	= 
					$resolver( [ 
						'type'		=> $type, 
						'params'	=> $params, 
						'full'		=> $full 
					] );
					
					if ( null === $content ) {
						$this->logger->warn( "Resolver output failed for type: {$type}" );
						$content = "<!-- Unknown node type: {$type} -->";
					}
				} catch ( \Throwable $e ) {
					$this->logger->warn( "Node resolver error for '{$type}': {$e->getMessage()}" );
					$content	= 
					"<!-- Error rendering node: {$type} -->";	
				}
			}
			
			$template = \str_replace( $full, $content, $template );
		}
		
		return $template;
	}
	
	/**
	 *  Block {template} detection
	 *  
	 *  @param string	$template	Raw template data
	 *  @param array	$context	Processing format data context
	 *  @return string
	 */
	private function blocks( string $template, array $context ) : string {
		\preg_match_all( 
			$this->patterns( 'block' ), $template, $matches, 
			\PREG_SET_ORDER 
		);
		
		foreach ( $matches as $match ) {
			$key		= $match[1];
			$content	= $match[2];
			$valid		= 
			\array_key_exists( $key, $context ) && ( null !== $context[$key] );
			
			$template	= 
			\str_replace( $match[0], $valid ? $content : '', $template );
		}
	
		return $template;
	}
	
	/**
	 *  Convert dot notation phrase
	 *  
	 *  @param string	$template	Template name
	 *  @param array	$vars		Placeholder value replacements
	 *  @return string			Translated phrase
	 *  
	 *  @example 
	 *  $template	= 
	 *  "Hello {{user.name}}, you have {{notifications.count}} messages.";
	 *  
	 *  $vars	= [
	 *  	'user'		=> [ 'name'	=> 'cypnk' ],
	 *  	'notifications'	=> [ 'count'	=> 3 ]
	 *  ];
	 *  echo template_interpolate( $template, $vars );
	 *  
	 *  Output: Hello cypnk, you have 3 new messages.
	 */
	private function interpolate( string $template, array $vars ) : string {
		$normal			= $vars;
		\ksort( $normal );
		
		$key			= 
		\hash( 'sha1', $template . \json_encode( $normal, \JSON_UNESCAPED_UNICODE ) );
		
		$this->cache[$key]	??= 
		\preg_replace_callback(
			'/\{\{\s*([\w\.]+)(?:\s*\|\s*([^\}]+))?\s*\}\}/',
			function ( $matches ) use ( $vars ) {
				$keys	= explode( '.', $matches[1] );
				$value	= $vars;
				
				foreach( $keys as $key ) {
					if ( \is_array( $value ) && \array_key_exists( $key, $value ) ) {
						$value	= $value[$key];
					} elseif( \is_object( $value ) && isset( $value->$key ) ) {
						$value	= $value->$key;
					} else {
						return isset( $matches[2] ) 
							? $matches[2]
							: $matches[0];
					}
				}
				
				if ( \is_scalar( $value ) ) { return ( string ) $value; }
				if ( \is_object( $value ) && \method_exists( $value, '__toString' ) ) {
					return ( string ) $value;
				}
				
				return $matches[0];
			}, $template
		);
		
		return $this->cache[$key];
	}
	
	/**
	 *  Variable strictness logic comparison helper
	 *  
	 *  @param mixed	$chk		Check target
	 *  @param mixed	$val		Source data
	 *  @param bool		$case_flag	Case sensitive comparison, if true
	 *  @return bool
	 */
	private function compare_var( mixed $chk, mixed $val, bool $case_flag ) : bool {
		if ( \is_bool( $chk ) || \is_bool( $val )) {
			return $chk === $val;
		}
		
		if ( \is_numeric( $chk ) && \is_numeric( $val ) ) {
			return ( float ) $chk === ( float ) $val;
		}
		
		$chk_cmp = ( string ) $chk;
		$val_cmp = ( string ) $val;
		
		return $case_flag ?
			\strcmp( $chk_cmp, $val_cmp ) === 0 : 
			\strcasecmp( $chk_cmp, $val_cmp ) === 0;
	}
	
	/**
	 *  Find any included templates files
	 *  
	 *  @param string	$template	Raw template data
	 *  @return array
	 */
	private function includes( string $template ) : array {
		\preg_match_all( 
			$this->patterns( 'incexists' ), 
			$template, 
			$matches, 
			\PREG_UNMATCHED_AS_NULL
		);
		
		return \array_unique( $matches['key'] ?? [] ); // Only keys
	}
	
	/**
	 *  Extract comparison flags
	 *  
	 *  @param string	$raw		Raw template data
	 *  @param bool		$default_case	Fallback case sensitivity, defaults to false (insensitive)
	 *  @return array
	 */
	private function extract_flags( string $raw, bool $default_case = false ) : array {
		static $conv	= [ 'int', 'float', 'bool', 'json' ];
		$parts		= explode( '|', $raw );
		$val		= \trim( \array_shift( $parts ) );
		$case_flag	= $default_case;
		
		$coerced	= false;
		foreach ( $parts as $flag ) {
			$flag = \strtolower( \trim( $flag ) );
			
			if ( !$coerced && \in_array( $flag, $conv ) ) {
				match( $flag ) {
					'int'	=> $val = ( int ) $val,
					'float'	=> $val = ( float ) $val,
					'bool'	=> $val = \filter_var( 
						$val, \FILTER_VALIDATE_BOOLEAN 
					),
					'json' => \json_validate( $val ) 
							? \json_decode( $val, true ) 
							: $val,
					default	=> null
				};
				
				$coerced = true;
				continue;
			}
			
			match( $flag ) {
				'ci'	=> $case_flag = true,
				'cs'	=> $case_flag = false,
				default	=> null
			};
		}
		
		$rval	= \is_string( $val ) ? \trim( $val ) : $val;
		return [ $rval, $case_flag ];
	}
	
	/**
	 *  Template logic processing helper
	 *  
	 *  @param string	$expr		Logic expression
	 *  @param array	$context	Processed data context
	 *  @param bool		$case_flag	Case sensitivity, true for sensitive match
	 *  @return bool
	 */
	private function logic( string $expr, array $context, bool $case_flag = false ) : bool {
		$patterns	= $this->patterns();
		if ( !\preg_match( $patterns['logic'], $expr, $m ) ) {
			return false;
		}
		
		$operator	= \strtolower( $m['operator'] );
		$var		= ( string ) ( $context[$m['variable']] ?? '' );
		$raw		= \trim( $m['value'], "\"'" );
		
		[ $val, $case_flag ] = $this->extract_flags( $raw, $case_flag );
		
		return match( $operator ) {
			'==='		=> $var === $val,
			'!=='		=> $var !== $val,
			'=='		=> $this->compare_var( $var, $val, $case_flag ),
			'!='		=> !$this->compare_var( $var, $val, $case_flag ),
			'>'		=> \is_numeric( $var ) && ( float ) $var > ( float ) $val,
			'<'		=> \is_numeric( $var ) && ( float ) $var < ( float ) $val,
			'>='		=> \is_numeric( $var ) && ( float ) $var >= ( float ) $val,
			'<='		=> \is_numeric( $var ) && ( float ) $var <= ( float ) $val,
			
			'in'		=> ( function() use ( $var, $val ) {
				$items = \is_array( $val ) ? $val : \array_map( 'trim', \explode( ',', ( string ) $val ) );
				return \in_array( ( string ) $var, \array_map( 'strval', $items ), true );
			} )(), 
			
			'contains'	=> (
				\is_string( $var ) &&
				( \is_string( $val ) || \is_numeric( $val ) ) &&
				( $case_flag
					? false !== \stripos( $var, ( string ) $val ) 
					: false !== \strpos( $var, ( string ) $val )
				)
			),
			
			default		=> false
		};
	}
	
	/**
	 *  And/Or logic match group
	 *  
	 *  @param string	$condition	Matched logic phrase
	 *  @param array	$context	Processed data context
	 *  @param bool		$case_flag	Case sensitivity, false for insensitive match
	 *  @return bool
	 */
	private function logic_group( 
		string	$condition, 
		array	$context, 
		bool	$case_flag	= false 
	) : bool {
		foreach ( \explode( '||', $condition ) as $or_group ) {
			$is_valid = true;
			
			foreach ( \explode( '&&', \trim( $or_group ) ) as $and_group ) {
				$and_group = trim( $and_group );
				
				if ( !$this->logic( $and_group, $context, $case_flag ) ) {
					$is_valid = false;
					break; // Short circuit AND group
				}
			}
			
			if ( $is_valid ) { return true; } // Short circuit OR group
		}
		
		return false;
	}
	
	/**
	 *  Load template file
	 *  
	 *  @param string	$path		Relative path for loading template
	 *  @param string	$theme		Optional theme directory, relative to '/themes/'
	 *  @param string	$root		Optional template root,
	 *  					defaults to '/views/' relative to TEMPLATE_DIR or __DIR__
	 *  @return string
	 */
	private function load( 
		string		$path, 
		?string		$theme	= null, 
		?string		$root	= null 
	) : string {
		static $allowed	= [ 'html', 'htm', 'tpl', 'txt' ];
		static $cache	= [];
		static $dir;
		
		$ext	= 
		\strtolower( \pathinfo( $path, \PATHINFO_EXTENSION ) ?: 'na' );
		
		if ( !\in_array( $ext, $allowed, true ) ) {
			$this->logger->error( "Disallowed template extension: {$ext}" );
			
			throw new 
			\RuntimeException( "Invalid template type" );
		}
	
		// Custom template file directory
		$dir		??= 
		\defined( 'TEMPLATE_DIR' ) 
			? \constant( 'TEMPLATE_DIR' )
			: __DIR__;
		
		// Custom view directory
		$vdir		= 
		( null === $root ) 
			? '/views/' 
			: '/' . \trim( $root, '/' );
		
		$vdir		= Sanitize::path_traversal( $vdir ) ?: '';
		$base		= @\realpath( $dir . $vdir );
		
		if ( !$base ) {
			$this->logger->error( "Invalid base path: {$base}" );
			
			throw new 
			\RuntimeException( "Template base path not found" );
		}
		
		$theme_path	= null === $theme ? '' : "/themes/{$theme}/";
		$relative	= $theme_path . '/' . \ltrim( $path, '/' );
		$relative	= \preg_replace( '#/+#', '/', $relative ); // Duplicate slash fix
		
		if ( \str_contains( $relative, '..' ) ) { // No traversal
			$this->logger->error( "Suspicious template path: {$path}" );
			
			throw new 
			\RuntimeException( "Invalid template path" );
		}
		
		$relative	= Sanitize::path_traversal( $relative ) ?: '';
		$full		= @\realpath( $base . '/' . $relative );
		if ( !$full || 0 !== \stripos( $full, $base ) ) {
			$this->logger->error( "Template path traversal attempt: {$path}" );
			
			throw new 
			\RuntimeException( "Invalid template path" );
		}
	
		if ( !\is_readable( $full ) ) {
			$this->logger->error( "Template not found: {$path}" );
			
			throw new 
			\RuntimeException( "Template not readable" );
		}
	
		$info	= $cache[$full] ??= \file_get_contents( $full );
		if ( false === $info ) {
			$this->logger->error( "Failed to read template: {$path}" );
			
			throw new 
			\RuntimeException( "Failed to read template" );
		}
		
		$this->logger->debug( "Loaded template: {$full}" );
		return $info;
	}
	
	/**
	 *  Preload default CSS classes
	 *  @return array
	 */
	private function template_classes() : array {
		$raw	= 
		\defined( 'TEMPLATE_CLASSES' )
			? ( string ) \constant( 'TEMPLATE_CLASSES' )
			: '{}';
		
		$json	= Util::json_udecode( $raw );
		return Util::placeholders( $json );
	}
	
	/**
	 *  Load predefined static template from constant
	 *  
	 *  @return array
	 */
	public function load_static() : array {
		$raw		= 
		\defined( 'TEMPLATES' ) 
			? ( string ) \constant( 'TEMPLATES' ) 
			: '';
		
		// Try to get a default loaded template if nothing defined
		if ( empty( $raw ) ) {
			$fraw	= 
			\defined( 'TEMPLATE_FILE' ) && \is_string( TEMPLATE_FILE )
				? \constant( 'TEMPLATE_FILE' )
				: '';
			
			if ( empty( $fraw ) || !\is_readable( $fraw ) )  { return []; }
			
			$file	= $this->load( $fraw );
			if ( empty( $file ) ) { return []; }
			
			$flines	= \explode( "\n", $file );
		} else { $flines = \explode( "\n", $raw ); }
		
		if ( !\is_array( $flines ) ) { return []; }
		
		$current	= null;
		$templates	= [];
		$buffer		= [];
		$phrase		= '/^\s*-{3,}\s*(tpl_[A-Za-z0-9_]+)\s*-{3,}\s*$/';
		
		foreach ( $flines as $line ) {
			// Match template
			if ( \preg_match( $phrase, $line, $m ) ) {
				if ( null !== $current ) {
					$templates[$current] = 
					\rtrim( \implode( "\n", $buffer ) );
				}
				
				$current = $m[1];
				$buffer  = [];
				continue;
			}
			
			// Skip comments
			if ( \preg_match( '/^\s*(##|;;|%%)/', trim( $line ) ) ) {
				continue;
			}
			
			if ( null !== $current ) { $buffer[] = $line; }
		}
		
		if ( null !== $current ) {
			$templates[$current]	= \rtrim( \implode("\n", $buffer ) );
		}
		
		return $templates;
	}
	
	/**
	 *  Partial/Fragment template loading helper
	 *  
	 *  @param string	$template	Raw template data
	 *  @param array	$vars		Content data
	 *  @param int		$depth		Maximum include depth, defaults to 5
	 *  @param array	$seen		Current list of templates already processing
	 *  @return string
	 */
	private function partials(
		string	$template,
		array	$vars		= [],
		int	$depth		= 0,
		array	$seen		= []
	) : string {
		$max_depth	= 5;
		if ( $depth > $max_depth ) {
			$this->logger->warn( "Max template include depth exceeded" );
			return $template;
		}
		
		$includes	=  $this->includes( $template );
		if ( empty( $includes ) ) {
			return $this->interpolate(
				$template,
				Util::placeholders( $vars )
			);
		}
		
		$partials	= [];
		foreach ( $includes as $key ) {
			if ( \in_array( $key, $seen, true ) ) {
				$this->logger->warn( "Circular include detected {$key}" );
				continue;
			}
			
			try {
				$partial_tpl			= 
				$this->load( "partials/{$key}.html" );
				
				$partials["{include:{$key}}"]	= 
				$this->partials(
					$partial_tpl,
					$vars,
					$depth + 1,
					[...$seen, $key]
				);
				
			} catch ( \Throwable $e ) {
				$this->logger->warn( "Partial not loaded: {$key}: {$e->getMessage()}" );
				$partials["{include:{$key}}"]	= '';
			}
		}
		
		// Merge partials with user-defined placeholders
		$merged = \array_merge( Util::placeholders( $vars ), $partials );
		return $this->interpolate( $template, $merged );
	}
	
	/**
	 *  On-template logic parser
	 *  
	 *  @param string	$template	Raw template data
	 *  @param array	$context	Processed data context
	 *  @param bool		$case_flag	Case sensitivity flag, defaults to false (insensitive)
	 *  @return string
	 */
	private function conditionals(
		string	$template,
		array	$context,
		bool	$case_flag	= false
	) : string {
		$patterns = $this->patterns();
		\preg_match_all(
			$patterns['ifelse'], $template, $matches, \PREG_SET_ORDER
		);
		
		foreach ( $matches as $match ) {
			$condition		= \trim( $match['condition'] );
			$if_content		= $match['if_content']		?? '';
			$elseif_condition	= $match['elseif_condition']	?? null;
			$elseif_content		= $match['elseif_content']	?? '';
			$else_content		= $match['else_content']	?? '';
			
			$replacement		= '';
			
			if ( $this->logic_group( $condition, $context, $case_flag ) ) {
				$replacement	= 
				$this->parse( $if_content, $context, $case_flag );
			} elseif (
				$elseif_condition && $this->logic_group(
					$elseif_condition, $context, $case_flag
				)
			) {
				$replacement	= 
				$this->parse( $elseif_content, $context, $case_flag );
			} elseif ( !empty( $else_content ) ) {
				$replacement	= 
				$this->parse(
					$else_content, $context, $case_flag
				);
			}
			
			$template	= \str_replace( $match[0], $replacement, $template );
		}
		
		return $template;
	}
	
	/**
	 *  Parse on-template rendering loops
	 *  
	 *  @param string	$template	Raw template data
	 *  @param array	$context	Processed data context
	 *  @param bool		$case_flag	Case sensitivity flag, defaults to false (insensitive)
	 *  @return string
	 */
	private function loops(
		string	$template, 
		array	$context, 
		bool	$case_flag	= false 
	) : string {
		$patterns	= $this->patterns();
		\preg_match_all( $patterns['loop'], $template, $matches, \PREG_SET_ORDER );
		
		foreach ( $matches as $match ) {
			$label		= \trim( $match['label'] );
			$alias		= $match['alias'] ?? 'value';
			$content	= $match['content'];
			
			// Ensure label exists and is an array
			if ( !isset( $context[$label] ) || !\is_array( $context[$label] ) ) {
				$template	= \str_replace( $match[0], '', $template );
				continue;
			}
			
			$rendered	= '';
			foreach ( $context[$label] as $item ) {
				$vars		= $context;
				$vars[$alias]	= $item;
				$rendered	.= $this->parse( $content, $vars, $case_flag );
			}
			
			$template	= \str_replace( $match[0], $rendered, $template );
		}
		
		return $template;
	}
	
	/**
	 *  Run hook in template with given attributes
	 *  
	 *  @param array	$m		Block label or marker
	 *  @param array	$context	Hook execution context
	 *  @param bool		$is_block	Caller is a block if true
	 */
	private function hook_run( array $m, array $context, bool $is_block ) : string {
		$name		= $m['name'];
		$content	= $m['content'] ?? '';
		$params		= $this->parse_tag_args( $m['args'] ?? '' );
		$result		= 
		$this->registry->run( $name, false, [
			'context'	=> $context,
			'default'	=> $content,
			'params'	=> $params 
		] );
		
		$html	= 
		( null !== $result->html )
			? $result->html
			: ( $is_block ? $content : '' );
		
		// Fragments after processed content or original content
		foreach ( $result->fragments() as $frag ) {
			$html .= $frag;
		}
		
		// Named content blocks
		if ( $is_block && $result->has_block( $name ) ) {
			foreach ( $result->blocks( $name ) as $block ) {
				$html .= $block;
			}
		}
		
		return $html;
	}
	
	private function hooks( string $template, array $context ) : string {
		// Block hooks
		$template = 
		\preg_replace_callback(
			$this->patterns( 'hookblock' ),
			function ( $m ) use ( $context ) {
				return $this->hook_run( $m, $context, true );
			},
			$template
		);
		
		// Inline hooks
		$template	= 
		\preg_replace_callback(
			$this->patterns( 'hook' ),
			function ( $m ) use ( $context ) {
				return $this->hook_run( $m, $context, false );
			},
			$template
		);
		
		return $template;
	}
	
	/**
	 *  Template parsing entry point
	 *  
	 *  @param string	$template	Raw template data
	 *  @param array	$context	Processed data context
	 *  @param bool		$case_flag	Case sensitivity flag, defaults to false (insensitive)
	 *  @return string			Fully parsed template
	 */
	public function parse( 
		string	$template, 
		array	$context,
		bool	$case_flag	= false 
	) : string {
		if ( empty( $template ) ) { return ''; }
		
		if ( \preg_match( $this->patterns()['incexists'], $template ) ) {
			$template = $this->partials( $template, $context, 0, [] );
		}
		
		$template	= $this->loops( $template, $context, $case_flag );
		$template	= $this->conditionals( $template, $context, $case_flag );
		$template	= $this->blocks( $template, $context );
		$template	= $this->interpolate( $template, $context );
		
		$resolvers	= [];
		try {
			if ( isset( $context['resolvers'] ) ) {
				$resolvers	= $context['resolvers'];
			} elseif ( isset( $context['resolver_loader'] ) ) {
				$loader		= $context['resolver_loader'];
				if ( \is_callable( $loader ) ) {
					$resolvers	= $loader();
				} else {
					$this->logger->warn( "Template resolver_loader is not a callable" );
				}
			}
		} catch( \Throwable $e ) {
			$this->logger->error( "Error loading resolver: {$e->getMessage()}" );
		}
		
		if ( !empty( $resolvers ) ) {
			$template = $this->resolve_nodes( $template, $resolvers, $context );
		}
		
		// Replace translation placeholders
		$template	= $this->lang->parse( $template );
		// CSS clases
		$template	= \strtr( $template, $this->classes );
		return $this->hooks( $template, $context );
	}
	
	/**
	 *  Store and send rendering templates
	 *  
	 *  @param string	$lable		Template name to send back
	 *  @param array	$reg		New templates to initiaize registry or override existing templates
	 *  @return string
	 */
	public function get( string $label, array $reg = [] ) : string {
		static $tpl	= [];
		
		// Preload static templates
		if ( empty( $tpl ) ) {
			$tpl = $this->load_static();
		}
		
		// New templates? Append to current store
		if ( !empty( $reg ) ) {
			$tpl = \array_merge( $tpl, $reg );
		}
		
		return $tpl[$label] ?? '';
	}
	
	/**
	 *  Core template renderer with data context
	 *  
	 *  @param string	$label		Root base template
	 *  @param array	$context	Data payload context(s)
	 *  @param bool		$case_flag	Case sensitivity flag
	 *  @return string
	 */
	public function render(
		string	$label, 
		array	$context	= [], 
		bool	$case_flag	= false 
	) : string {
		$tpl	= $this->get( $label );
		return $this->parse( $tpl, $context, $case_flag );
	}
}


/**
 *  @class Content formatting
 */
class Format extends Instance {
	
	/**
	 *  @var array<string, callback> Paragraph-level cleanup filters
	 */
	private array $para_filters;
	
	/**
	 *  @var array<string,callback> Code block cleanup filters
	 */
	private array $code_filters;
	
	/**
	 *  @var string Date string format
	 */
	private string $nice_date;
	
	/**
	 *  @var array<string, callable> Hosted embed wrappers
	 */
	private array $hosted;
	
	/**
	 *  @var array<string,callable> Markdown formatting
	 */
	private array $mark_format;
	
	/**
	 *  Format constructor
	 *  
	 *  @param Config	$config		Configuration settings
	 *  @param Logger	$logger		Event and error logging
	 *  @param Language	$language	Language loading and translations
	 *  @param Template	$template	Rendering and content transformation
	 */
	public function __construct(
		public readonly Config		$config,
		public readonly Logger		$logger,
		public readonly Language	$language,
		public readonly Template	$template
	) {}
	
	public static function create( ?Container $container = null ) : static {
		$container	??= Container::instance();
		$config		= $container->get( Config::class );
		$logger		= $container->get( Logger::class );
		$language	= $container->get( Language::class );
		$template	= $container->get( Template::class );
		
		return new static( $config, $logger, $language, $template );
	}
	
	/**
	 * Convert an unformatted text block to paragraphs
	 * 
	 *  @link http://stackoverflow.com/a/2959926
	 *  @param string	$val		Filter variable
	 *  @param bool		$skip_code	Ignore code blocks
	 *  @return string
	 */
	public function paragraphs( string $val, bool $skip_code = false ) : string {
		
		// Escape excluded markdown-sensitive characters
		static $esc	= [
			'\\#'	=> '&#35;',
			'\\*'	=> '&#42;',
			'\\-'	=> '&#45;',
			'\\:'	=> '&#58;',
			'\\>'	=> '&#62;',
			'\\['	=> '&#91;',
			'\\]'	=> '&#93;',
			'\\`'	=> '&#96;',
			'\\~'	=> '&#126;'
		];
		$out = \strtr( $val, $esc );
		
		// Escape block level code first
		if ( !$skip_code ) {
			// Format inside code tags
			$out = \preg_replace_callback( '/<code>(.*)<\/code>/ism',
			function ( $m ) {
				if ( empty( $m[1] ) ) { return ''; }
				
				return 
				$this->template->render( 'tpl_codeblock', [ 
					'code' => Sanitize::escape_text( \trim( $m[1] ), false, false )
				] );
			}, $out );	
		}
		
		$this->para_filters	??= [
			// Turn consecutive line breaks to new paragraph
			'#\s{2,}\n|\n{2}#'		=> function( $m ) { return '</p><p>'; },
			
			// Turn consecutive <br>s to paragraph breaks
			'#(?:<br\s*/?>\s*?){2,}#'	=> function( $m ) { return '</p><p>'; },
			
			// Remove <br> abnormalities
			'#<p>(\s*<br\s*/?>)+#'		=> function( $m ) { return '</p><p>'; },
			
			'#<br\s*/?>(\s*</p>)+#'		=> function( $m ) { return '<p></p>'; },
			
			// Breaks after tags
			'#</([\w\d]+)>(\s*<br\s*/?>)#'	=> function( $m ) { return '</' . $m[1] . '>'; },
		];
		
		$out		= \preg_replace_callback_array( $this->para_filters, $out );
		if ( $skip_code ) { return $out; }
		
		$this->code_filters	??= [
			// Remove <br>, <p> tags inside <pre> and <code>
			'#<(pre|code)(.*)?>(.*)<\/\1>#ism'	=>
			function( $m ) {
				$v = \preg_replace( '#<br\s*/?>#', "\n", $m[3] );
				$v = \strtr( $v, [ 
					'</p><p>'	=> "\n\n",
					'<p>'		=> ''
				] );
				$t = $m[2] ?? '';
				return "<{$m[1]}{$t}>{$v}<\/{$m[1]}>";
			},
			
			// Block of code
			'#^`{3,}([^`{3,}]+)`{3,}#mU'		=>
			function( $m ) {
				return
				$this->template->render( 'tpl_codeblock', [ 
					'code' => Sanitize::escape_text( \trim( $m[1] ), false, false )
				] );
			}
		];
		
		return \preg_replace_callback_array( $this->code_filters, $out );
	}
	
	/**
	 *  Parse out and format footnotes, if given
	 *  
	 *  @param string	$html		Content body
	 *  @param array	$footnotes	Unformated list of footnotes
	 *  @return string
	 */
	public function footnotes( string $html, array $footnotes ) : string {
		// No footnotes? Send content as-is
		if ( empty( $footnotes ) ) { return $html; }
		
		$slug	= '';		// Footnote ID link slug
		$foot	= '';		// Formatted footnote
		$id	= 0;		// Footnote marker counter
		$blink	= '';		// Footnote marker backlink reference slug
		$back	= [];		// Formatted markers per footnote
		$multi	= false;	// Multiple backlinks to body text
		
		// Replace placeholder markers with links
		foreach( $footnotes as $k => $v ) {
			// No placeholders in body text?
			if ( empty( $v['markers'] ) ) { continue; }
			
			// Generate ID slug from part of footnote and its hash
			$slug	= 
			Sanitize::slug( 
				Text::strim( \strip_tags( $v['footnote'] ), 20 ) 
			) . '-' . \hash( 'crc32b', $v['footnote'] );
			
			// Multiple backlinks to this footnote?
			$multi	= 
			( count( $v['markers'] ) > 1 ) ? true : false;
			
			foreach( $v['markers'] as $m ) {
				
				// Marker link slug ID 
				$id	= count( $back ) + 1;
				$blink	= $slug . '-' . $id;
				
				// Backlink to body text location
				// Use the ID if there are multiple backlinks
				$back[] = 
				$this->template->render( 'tpl_footnote_back', [
					'link'		=> $blink,
					'phrase'	=> $multi ? $id : $k
				] );
				
				// Replace marker in body text with link to footnote
				// TODO: Move this to template loops
				$html = 
				\strtr( $html, [ $m =>
					$this->template->render( 'tpl_footlink', [ 
						'link'		=> $slug,
						'id'		=> $blink,
						'phrase'	=> $k
					] ) 
				] );
				$id++;
			}
			
			$foot .= 
			$this->template->render( 'tpl_footnote', [
				'backlinks'	=> 
				$multi 
					? $k . '. ' . \implode( ', ', $back ) 
					: $back[0],
				'id'		=> $slug,
				'footnote'	=> $v['footnote']
			]  );
			
			// Reset after each footnote
			$back	= [];
			$id	= 0;
		}
		
		return $html . 
		$this->template->render( 'tpl_footnote_wrap', [
			'{footnotes}'	=> $foot
		] );
	}
	
	/**
	 *  Friendly datetime stamp
	 *  
	 *  @param mixed	$stamp		Raw datetime stamp, defaults to now
	 *  @return string
	 */
	public function nice_date( $stamp = null ) : string {
		$this->nice_date ??= 
		$this->language->term( 
			'date_nice', $this->config->setting( 'date_nice', 'l, F j, Y' ) 
		);
		
		return \gmdate( $this->nice_date, Util::time_string_int( $stamp ) );
	}
	
	/**
	 *  Clean entry title
	 *  
	 *  @param mixed	$text	Raw title entered by the user
	 *  @param int		$max	Maximum string length
	 *  @return string
	 */
	public function title( mixed $text, int $max = 255 ) : string {
		if ( \is_array( $text ) ) { return ''; }
		
		// Unify spaces, tabs, returns etc...
		return 
		Text::strim( Sanitize::spaces( ( string ) $text ), $max );
	}
	
	/**
	 *  Label name ( ASCII only )
	 *  
	 *  @param string	$text	Raw label entered into field
	 *  @return string
	 */
	public function label( string $text ) : string {
		$text	= Sanitize::spaces( $text, '_' );
		
		return 
		Text::strim( \preg_replace( 
			'/[^a-z0-9_\-\.]/i', '', Sanitize::normalize( $text ) 
		), 50 );
	}
	
	/**
	 *  Process multiple comma delimited whitelists and filter label names
	 *  
	 *  @param array	$groups		Raw key-value pairs
	 *  @param bool		$lower		Values should be lowercase lists
	 *  @return array
	 */ 
	public function whitelists( array $groups, bool $lower = false ) : array {
		$ext = [];
		foreach ( $groups as $k => $v ) { 
			$ext[$this->label( $k )] = 
			\implode( ',', Util::trimmed_list( $v, $lower ) );
		}
		
		return $ext;
	}
	
	/**
	 *  Embedded media shortcode list helper and hook trigger
	 *  
	 *  @param array	$custom		Overriden embed HTML templates
	 *  @return array
	 */
	public function hosted_embeds( ?array $custom = null ) : array {
		$this->hosted ??= [
			// YouTube syntax
			'/\[youtube http(s)?\:\/\/(www)?\.?youtube\.com\/watch\?v=([0-9a-z_\-]*)(?:\&t\=([\d]*)s)?\]/is'
			=> \strtr( $this->template->get( 'tpl_youtube' ), [ '{src}' => '$3', '{time}' => ( '$4' ?? '0' ) ] ),
			
			'/\[youtube http(s)?\:\/\/(www)?\.?youtu\.be\/([0-9a-z_\-]*)(?:\?t\=([\d]*))?\]/is'
			=> \strtr( $this->template->get( 'tpl_youtube' ), [ '{src}' => '$3', '{time}' => ( '$4' ?? '0' ) ] ),
			
			'/\[youtube ([0-9a-z_\-]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_youtube' ), [ '{src}' => '$1' ] ),
			
			// Vimeo syntax
			'/\[vimeo ([0-9]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_vimeo' ), [ '{src}' => '$1' ] ),
			
			'/\[vimeo http(s)?\:\/\/(www)?\.?vimeo\.com\/([0-9]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_vimeo' ), [ '{src}' => '$3' ] ),
			
			// Peertube (any instance)
			'/\[peertube http(s)?\:\/\/(.*?)\/videos\/watch\/([0-9\-a-z_]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_peertube' ), [ '{src_host}' => '$2', '{src}' => '$3' ] ),
			
			// Archive.org
			'/\[archive http(s)?\:\/\/(www)?\.?archive\.org\/details\/([0-9\-a-z_\/\.]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_archiveorg' ), [ '{src}' => '$3' ] ),
			
			'/\[archive ([0-9a-z_\/\.]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_archiveorg' ), [ '{src}' => '$1' ] ),
			
			// LBRY/Odysee syntax
			'/\[(lbry|odysee) http(s)?\:\/\/(.*?)\/\$\/download\/([\pL\pN\-_]*)\/\-?([0-9a-z_]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_lbry' ), [ 
				'{src_host}' => '$3', '{slug}' => '$4', '{src}' => '$5' 
			] ),
			
			'/\[lbry lbry\:\/\/\@(.*?)\/([\pL\pN\-_]*)(\#[\pL\pN\-_]*)?(\s|\/)([\pL\pN\-_]*)\]/is'
			=> \strtr( $this->template->get( 'tpl_lbry' ), [ 
				'{src_host}' => 'lbry.tv', '{slug}' => '$2', '{src}' => '$5' 
			] ),
			
			'/\[(?:utreon|playeur) (?:http(s)?\:\/\/(www\.)?)?(?:utreon|playeur)\.com\/v\/([0-9a-z_\-]*)(?:\?t\=([\d]*))?\]/is'
			=> \strtr( $this->template->get( 'tpl_playeur' ), [ '{src}' => '$3', '{time}' => ( '$4' ?? '0' ) ] )
			
		];
		
		if ( !empty( $custom ) ) {
			$this->hosted = \array_merge( $this->hosted, $custom );
			$this->logger->debug( 'Custom hosted embed list merged to formatter' );
		}
		return $this->hosted;
	}
	
	/**
	 *  Parse caption/subtitle definitions if any are specified
	 *  
	 *  @param string	$cc	Combined caption definitions
	 *  @param string	$prefix	Source path prefix
	 *  @return string
	 */
	public function extract_cc( string $cc, string $prefix = '' ) : string {
		$cc	= \trim( $cc );
		if ( empty( $cc ) ) { return ''; }
		
		$dd	= '';
		$src	= '';
		$lang	= '';
		$id	= '';
		$p	= [];
		
		// Find multiple caption definitions if any
		$defs	= Util::trimmed_list( $cc, false, '][' );
		
		// Parse captions
		foreach ( $defs as $d ) {
			if ( empty( $d ) ) { continue; }
			
			\parse_str( $d, $p );
			
			if ( empty( $p ) || !\is_array( $p ) ) {
				$p = [];
				continue;
			}
			
			// Parse only if all elements are strings
			foreach ( $p as $k => $v ) {
				if ( is_array( $v ) ) {
					$p[$k] = 
					empty( $v[0] ) ? '' : ( 
						\is_array( $v[0] ) ? '' : ( string ) $v[0] 
					);
				} else {
					$p[$k] = ( string ) $v;
				}
			}
			
			// Prefix prepended source path
			$src	= 
			Sanitize::prepend_path( $p['src'] ?? $p['source'] ?? '', $prefix );
			
			// Language name if specified
			$lang	= 
			Sanitize::bland( $p['lang'] ?? $p['language'] ?? '--', true );
			
			// Is default?
			$id	= empty( $p['default'] ) ? '' : 'default';
			
			// Language or plain subtitle
			$dd	.= empty( $lang ) ? 
			\strtr( $this->template->get( 'tpl_cc_nl_embed' ), [
				'{src}'		=> $src,
				'{default}'	=> $id
			] ) : 
			\strtr( $this->template->get( 'tpl_cc_embed' ), [
				'{label}'	=> 
				Sanitize::bland( 
					$p['label'] ?? $p['name'] ?? $lang, 
					true
				),
				'{src}'		=> $src,
				'{lang}'	=> $lang,
				'{default}'	=> $id
			] );
			$p	= [];
		}
		
		return $dd;
	}
	
	/**
	 *  Embedded media
	 *  
	 *  @param string	$html		Pre-filtered HTML to replace media tags
	 *  @param string	$prefix		Source path prefix
	 *  @param array	$custom		Overriden embed HTML templates
	 *  @return string
	 */
	public function embeds( string $html, string $prefix = '', ?array $custom = null  ) : string {
		static $hosted;
		static $media;	// Locally uploaded
	
		// Uploaded media embedding
		static $rx = '/\[(?<type>audio|video) ' . 
				'(?:\[(?<captions>(.*?))\]\s+?)?' . 
				'(?:\((?<preview>.*?)\)\s+?)?' . 
				'(?<src>[^\]]+)\]/s';
		
		// First run?
		$hosted	??= $this->hosted_embeds( $custom );
		$media	??= [ $rx => 
			function( $m ) use ( $prefix ) {
				$i = \trim( $m['type'] ?? '' );		// Media type
				$p = \trim( $m['preview'] ?? '' );	// Thumbnail or preview
				
				// Use prefix for relative paths
				$u = Sanitize::prepend_path( \trim( $m['src'] ?? '' ), $prefix );
				
				// Parse caption definitions if any
				$c = $this->extract_cc( $m['captions'] ?? '', $prefix );
				
				switch( $i ) {
					case 'audio':
						return Sanitize::is_safe_ext( $u, $this->config->ext_groups( 'audio' ) ) ?
						\strtr( 
							$this->template->get( 'tpl_audio_embed' ), 
							[ '{src}' => $u ] 
						) : '';
					
					case 'video':
						if ( !Sanitize::is_safe_ext( $u, $this->config->ext_groups( 'video' ) ) ) {
							return '';
						}
						
						return empty( $p ) ? 
						// No preview
						\strtr( $this->template->get( 'tpl_video_np_embed' ), [ 
							'{src}'		=> $u,
							'{detail}'	=> $c
						] ) : 
						
						// With preview
						\strtr( $this->template->get( 'tpl_video_embed' ), [ 
							'{preview}'	=> Sanitize::prepend_path( $p, $prefix ),
							'{src}'		=> $u,
							'{detail}'	=> $c
						] );
						
					default:
						return '';
				}
			}
		];
		
		$html	= 
		\preg_replace( 
			\array_keys( $hosted ), 
			\array_values( $hosted ), 
			$html 
		);
		
		return \preg_replace_callback_array( $media, $html );
	}
	
	/**
	 *  Convert row string to list of cells
	 *  
	 *  @param string	$row		Matched plain text row cells
	 *  @param bool		$is_align	This is an alignment row if true
	 *  @return array
	 */
	public function table_cells( string $row, bool $is_align = false ) : array {
		$row = \trim( $row, '|' );
		
		// Split by vertical pipes, skipping any escaped
		$c =  empty( $row ) ? [] : 
		\preg_split( 
			'/[^\\\\]\|' . ( $is_align ? '|[^\\\\]\+/' : '/' ), $row
		);
		return ( false === $c )? [] : $c;
	}
	
	/**
	 *  Format table row with each cell aligned as designated
	 *  
	 *  @param array	$cells	Column cells in a single table row
	 *  @param array	$align	Formatting alignment definition
	 *  @param string		$tpl	Cell rendering template
	 *  @param int		$oe	Optional odd/even row selector
	 *  @return string
	 */
	public function table_row( array $cells, array $align, string $tpl, int $oe = 0 ) : string {
		if ( empty( $cells ) ) {
			return \strtr( $this->template->get( 'tpl_table_row' ), [ '{cells}' => '' ] );
		}
		
		$i	= 0;		// Row cell counter
		$cells	= 
		\array_map( function( $r ) use ( $align, $tpl, &$i ) {
			switch ( $align[$i] ?? '' ) {
				// Left align
				case 'l':
					$r = \strtr( $this->template->get( $tpl ), [ 
						'{align}'	=> 'left',
						'{data}'	=> $r
					] );
					break;
				
				// Center align
				case 'c': 
					$r = \strtr( $this->template->get( $tpl ), [ 
						'{align}'	=> 'center',
						'{data}'	=> $r
					] );
					break;
				
				// Right align
				case 'r':
					$r = \strtr( $this->template->get( $tpl ), [ 
						'{align}'	=> 'right',
						'{data}'	=> $r
					] );
					break;
				
				// No alignment
				default:
					$r = \strtr( $this->template->get( $tpl ), [ 
						'{align}'	=> '',
						'{data}'	=> $r
					] );
			}
			
			$i++;
			return $r;
			
		}, $cells );
		
		// No Odd/Even
		if ( empty( $oe ) ) {
			return 
			\strtr( $this->template->get( 'tpl_table_row' ), [ 
				'{cells}' => \implode( '', $cells ) 
			] );
		}
		
		return ( 0 == $oe % 2 ) 
			? \strtr( $this->template->get( 'tpl_table_row_even' ) , [ '{cells}' => \implode( '', $cells ) ] ) 
			: \strtr( $this->template->get( 'tpl_table_row_odd' ), [ '{cells}' => \implode( '', $cells ) ] );
	}
	
	/**
	 *  Table formatting helper
	 *  
	 *  @param array	$m	Regex found match
	 *  @return string
	 */
	public function table( array $m ) : string {
		// Table cell alignment definition
		$align = 
		\array_map( static function( $a ) {
			$a = \trim( $a );
			
			return 
			empty( $a ) ? '' : (
				// Left align?
				\str_starts_with( $a, ':' ) ? (
					// And right? Center
					\str_ends_with( $a, ':' ) ? 'c' : 'l' // Or left only
				) : (
					// Right only?
					\str_ends_with( $a, ':' ) ? 'r' : '' // Or nothing
				) 
			);
		}, $this->table_cells( $m['align'] ?? '' , true ) );
		
		// Cell templates
		$cell_tpl	= $this->template->get( 'tpl_table_cell' );
		$hcell_tpl	= $this->template->get( 'tpl_table_h_cell' );
		
		// Table column headers
		$headers	= 
		$this->table_row( 
			$this->table_cells( $m['headers'] ?? '' ), 
			$align, 
			$hcell_tpl
		);
		
		// Table column footers
		$footers	= 
		$this->table_row( 
			$this->table_cells( $m['footers'] ?? '' ), 
			$align,
			$cell_tpl
		);
		
		// Odd/Even rows
		$oe		= 1;
		
		// Table body rows
		$rows	= 
		\array_map( function( $r ) use ( $cell_tpl, $align, &$oe ) {
			return 
			$this->table_row( 
				$this->table_cells( $r ), 
				$align, 
				$cell_tpl,
				$oe
			);
			$oe++;
		}, Text::split_lines( $m['rows'] ?? '', -1, true ) );
		
		$body = \implode( '', $rows );
		
		return match( true ) {
			// Table with headers and footers
			!empty( $headers ) && !empty( $footers )	=> 
			$this->template->render( 'tpl_table', [ 
				'thead' 		=> $headers,
				'tfoot' 		=> $footers,
				'tbody' 		=> $body
			] ),
			
			// No headers, but with footers
			empty( $headers ) && !empty( $footers )		=> 
			$this->template->render( 'tpl_table_nh', [ 
				'tfoot' 		=> $footers,
				'tbody'			=> $body
			] ),
			
			// No footers, but with headers
			!empty( $headers ) && empty( $footers )		=> 
			$this->template->render( 'tpl_table_nh', [ 
				'thead' 		=> $headers,
				'tbody'			=> $body
			] ),
			
			// No headers or footers
			default						=>
			$this->template->render( 'tpl_table_nh_nf', [ 
				'tbody' => $body
			] )
		};
	}
	
	/**
	 *  Convert Markdown formatted text into HTML tags
	 *  
	 *  Inspired by : 
	 *  @link https://gist.github.com/jbroadway/2836900
	 *  
	 *  @param string	$html		Pacified text to transform into HTML
	 *  @param string	$prefix		URL prefix to prepend text
	 *  @param array	$override	Override filters
	 *  @return string
	 */
	public function markdown(
		string	$html,
		string	$prefix		= '',
		?array	$override	= null
	) : string {
		// Running footnotes
		static $running_f	= 0;
		$footnotes		= [];
		$fmarkers		= [];
		
		$this->mark_format	??= [
			// Links / Images with alt text and titles
			'/(\!)?\[([^\[]+)\]\(([^\"\)]+)(?:\"(([^\"]|\\\")+)\")?\)/s'	=> 
			function( $m ) use ( $prefix ) {
				$i = \trim( $m[1] );
				$t = \trim( $m[2] );
				$u = \trim( $m[3] );
				
				// Use prefix for relative paths
				$u = Sanitize::prepend_path( $u, $prefix );
				
				// If this is a plain link
				if ( empty( $i ) ) {
					return 
					\sprintf( "<a href='%s'>%s</a>", $u, Sanitize::escape_text( $t ) );
				}
				
				// This is an image
				// Fix titles / alt text
				$a = Sanitize::escape_text( \strtr( $m[4] ?? $t, [ '\"' => '"' ] ), false, false );
				return
				\sprintf( "<img src='%s' alt='%s' title='%s' />", $u, Sanitize::escape_text( $t ), $a );
			},
			
			// Bold / Italic / Deleted / Quote text
			'/(\*(\*)?|\~\~|\:\")(.*?)\1/'	=>
			function( $m ) {
				$i = \strlen( $m[1] );
				$t = \trim( $m[3] );
				
				switch ( true ) {
					case ( false !== \strpos( $m[1], '~' ) ):
						return \sprintf( "<del>%s</del>", $t );
						
					case ( false !== \strpos( $m[1], ':' ) ):
						return \sprintf( "<q>%s</q>", $t );
							
					default:
						return ( $i > 1 ) ?
							\sprintf( "<strong>%s</strong>", $t ) : 
							\sprintf( "<em>%s</em>", $t );
				}
			},
			
			// Centered text
			'/(\n(\-\>+)|\<center\>)([\pL\pN\s]+)((\<\-)|\<\/center\>)/'	=> 
			function( $m ) {
				$t = \trim( $m[3] );
				return \sprintf( '<div class="center;">%s</div>', $t );
			},
			
			// Headings
			'/\n([#]{1,6}+)\s?(.+)/'			=>
			function( $m ) {
				$h = \strlen( trim( $m[1] ) );
				$t = \trim( $m[2] );
				return \sprintf( "<h%s>%s</h%s>", $h, $t, $h );
			}, 
			
			// List items
			'/\n(\*|([0-9]\.+))\s?(.+)/'		=>
			function( $m ) {
				$i = \strlen( $m[2] );
				$t = \trim( $m[3] );
				return ( $i > 1 ) ?
					\sprintf( '<ol><li>%s</li></ol>', $t ) : 
					\sprintf( '<ul><li>%s</li></ul>', $t );
			},
			
			// Merge duplicate lists
			'/<\/(ul|ol)>\s?<\1>/'			=> 
			function( $m ) { return ''; },
			
			// Blockquotes
			'/\n\>\s(.*)/'				=> 
			function( $m ) {
				$t = \trim( $m[1] );
				return \sprintf( '<blockquote><p>%s</p></blockquote>', $t );
			},
			
			// Merge duplicate blockquotes
			'/<\/(p)><\/(blockquote)>\s?<\2>/'	=>
			function( $m ) { return ''; },
			
			// Horizontal rule
			'/\n-{5,}/'				=>
			function( $m ) { return '<hr />'; },
			
			// Fix paragraphs after block elements
			'/\n([^\n(\<\/ul|ol|li|h|blockquote|code|pre)?]+)\n/'		=>
			function( $m ) { return '</p><p>'; }, 
			
			// Inline code (untrimmed)
			'/[^\`]\`([^\n`]+)\`/'			=>
			function( $m ) {
				return 
				\strtr( $this->template->get( 'tpl_codeinline' ), [ 
					'{code}' => Sanitize::escape_text( \trim( $m[1] ), false, false )
				] );
			},
			
			// Footnote
			'/(?:\[\^)(?<phrase>[[:alnum:]_\-]*)(?:\])((?:\:)(?:\s+)?' . 
			'(?<footnote>[[:print:]]*))?/si' =>
			function( $m ) use ( &$footnotes, &$running_f, &$fmarkers ) {
				
				// Definition missing? Make a placeholder
				if ( empty( $m['footnote'] ) ) {
					// Total running footnotes
					$running_f++;
					
					// Create placeholder slug
					$slug		= 
					'{footnote_marker_' . $running_f . '-' . 
					Sanitize::slug( ( string ) $m['phrase'] ) . '}';
					
					// Create list for this phrase
					$fmarkers[$m['phrase']] ??= [];
					
					// Placeholder slug and link text phrase
					$fmarkers[$m['phrase']][] = $slug;
					return $slug;
				}
				
				// Footnote definition made separately
				$footnotes[$m['phrase']] = [
					'footnote'	=> $m['footnote'],
					'markers'	=> 
						$fmarkers[$m['phrase']] ?? []
				];
				return '';
			},
			
			// Tables
			'/(?:\|(?<headers>[^\n]+)\|\n{1}(?:[\+\:\|\-])' . 
			'(?<align>[\+\:\|\-]{1,})(?:[\|\+]\r?\n){1})?' . 
			'(?<rows>(?:\|[^\n=]+\|\n){1,})(?:\|[=\|]+\|\n\|' . 
			'(?<footers>[^\n]+)(?:\|\n))?/m'	=>
			function( $m ) { return empty( $m ) ? '' : $this->table( $m ); }
		];
		
		// Merge custom markdown formatting
		if ( !empty( $override ) ) {
			$this->mark_format = \array_merge( $this->mark_format, $override );
		}
		$html	= \preg_replace_callback_array( $this->mark_format, $html );
		
		// Parse out footnotes, if any
		return $this->footnotes( $html, $footnotes );
	}
	
	/**
	 *  Content HTML filter
	 *  
	 *  @param string	$value		Unformatted content
	 *  @param bool		$use_fmt	Use markdown formatting, if true
	 *  @param array	$tag_map	Whitelist of allowed HTML tags, attributes, values etc...
	 *  @param string	$prefix		URL path prefix
	 *  @param bool		$sembed		Skip embedded media shortcodes if true
	 *  @param array	$override	Override filters
	 *  @param array	$custom		Custom embedded templates
	 *  @return string
	 */
	public function body( 
		string	$value, 
		bool	$use_fmt	= true,
		array	$tag_map	= [],
		string	$prefix		= '', 
		bool	$sembed		= false,
		?array	$override	= null,
		?array	$custom		= null
	) : string {
		static $sanity;
		
		if ( !isset( $sanity ) ) {
			if ( Util::missing( 'libxml_clear_errors' ) ) {
				$sanity	= false;
				$this->logger->error( 
					'The libxml extension is required for HTML formatting.' 
				);
				return '';
			}
			
			$sanity	= true;
		}
		
		if ( !$sanity ) { return ''; }
		
		// Remove preceding/trailing slashes
		$prefix		= \trim( $prefix, '/' );
		
		// Preliminary cleaning
		$html		= Sanitize::filter( $value, true );
		
		// Nothing to format?
		if ( empty( $html ) ) { return ''; }
		
		// Apply formatting, if enabled
		if ( $use_fmt ) {
			$html		= 
			$this->markdown( 
				html		: $html, 
				prefix		: $prefix, 
				override	: $override 
			);
		}
		
		// Nothing formatted?
		if ( empty( $html ) ) { return ''; }
		
		// Clean up HTML
		$clean		= 
		$this->paragraphs( 
			Sanitize::html( 
				html	: $this->paragraphs( $html, false ), // Line breaks and code
				tag_map	: $tag_map ?: $this->config->setting( 'tag_map', '{}', 'json' ) 
			),
			true
		);
		
		if ( $sembed ) { return $clean; }
		
		// Apply embedded media
		return $this->embeds( 
			html	: $clean, 
			prefix	: $prefix, 
			custom	: $custom 
		);
	}
}


/**
 *  Main route attribute
 */
#[Attribute( Attribute::TARGET_METHOD | Attribute::TARGET_FUNCTION | Attribute::IS_REPEATABLE )]
class Route {
	
	/**
	 *  Route consturctor
	 *  
	 *  @param string	$pattern	Match regex pattern
	 *  @param string	$method		Normalized request method
	 *  @param array	$roles		Optional user roles
	 *  @param string	$name		Optional main handler
	 *  @param array	$middleware	Added handlers before main handler
	 *  @param bool		$auth		Requrires authentication (for plugin use)
	 */
	public function __construct(
		public readonly	string	$pattern,
		public readonly	string	$method		= 'get',
		public readonly	array	$roles		= [],
		public readonly	?string	$name		= null,
		public readonly	array	$middleware	= [],
		public readonly	bool	$auth		= false
	) {}
}

/**
 *  @class Plugin and nested class route discovery
 */
final class RouteDiscovery {
	
	public function __construct( public readonly Container $container ) {}
	
	/**
	 *  Scan for any routes in method
	 *  
	 *  @param string		$class	Scanning class to build invoke or callback array
	 *  @param ReflectionMethod	$method	Currently scanning method
	 *  @return array			Complied routes
	 */
	public function routes( string $class, \ReflectionMethod $method ) : array {
		$routes		= [];
		$attrs		= $method->getAttributes( Route::class );
		$name		= $method->getName();
		$handler	= $name === '__invoke' ? $class : [ $class, $name ];
		
		foreach ( $attrs as $attr ) {
			$route = $attr->newInstance();
			
			$routes[] = [
				'pattern'	=> $route->pattern,
				'method'	=> \strtolower( $route->method ),
				'roles'		=> $route->roles,
				'handler'	=> $handler,
				'name'		=> $route->name ?? $name,
				'auth'		=> $route->auth,
				'middleware'	=> $route->middleware
			];
		}
		
		return $routes;
	}
	
	/**
	 *  Test class for any scannable methods and load their hooks, if any
	 *  
	 *  @param string	$class	Scanning class name
	 *  @return array		Compiled handlers
	 */
	public function discover( string $class ) : array {
		$ref		= new \ReflectionClass( $class );
		$handlers	= [];
		$methods	= $ref->getMethods( \ReflectionMethod::IS_PUBLIC );
		
		foreach ( $methods as $method ) {
			$routes = $this->routes( $class, $method );
			if ( empty( $routes ) ) { continue; }
			foreach ( $routes as $r ) {
				$handlers[] = $r;
			}
		}
		return $handlers;
	}
	
	/**
	 *  Parse list of discovered classes
	 *  
	 *  @param array	$classes	List of class names
	 */
	public function classes( array $classes ) : array {
		$handlers	= [];
		foreach ( $classes as $class ) {
			if ( !\class_exists( $class ) ) { continue; }
			$handlers = \array_merge( $handlers, $this->discover( $class ) );
		}
		
		return $handlers;
	}
}

/**
 *  @class Routing and paths
 */
final class Router extends Instance {
	
	/**
	 *  @var array Path matching regular expressions
	 */
	private array $type_patterns;
	
	/**
	 *  @var array Compiled routes
	 */
	private array $routes		= [];
	
	/**
	 *  @var RouteDiscovery Class and method based route scanner
	 */
	public readonly RouteDiscovery	$discovery;
	
	/**
	 *  Router constructor
	 *  
	 *  @param Container $container	Class instance handler
	 */
	public function __construct( public readonly Container $container ) {
		// Start with core classes
		$this->discovery = new RouteDiscovery( $this->container );
	}
	
	public static function create( ?Container $container = null ) : static {
		return new static( $container ?? Container::instance() );
	}
	
	public function add( array $route ) : void {
		$this->routes[] = $route;
	}
	
	public function core( array $classes ) {
		foreach ( $this->discovery->classes( $classes ) as $route ) {
			$this->add( $route );
		}
	}
	
	/**
	 *  Get matching type placeholder replacements
	 *  
	 *  @param array	$new_patterns	Optional newly registered patterns
	 *  @return array
	 */
	private function patterns( ?array $new_patterns = null ) : array {
		// Preset patterns
		$this->type_patterns ??= 
		$this->container->get( Config::class )->setting( 'type_patterns', [
			'path'		=> '.+',
			'int'		=> '\d+',
			'str'		=> '[^/]+',
			'uuid'		=> '[0-9a-fA-F\-]{36}',
			'slug'		=> '[a-z0-9\-]{1,100}',
			'hex'		=> '[0-9a-fA-F]{1,200}',
			'alpha'		=> '[a-zA-Z]+',
			'bool'		=> 'true|false|1|0',
			'email'		=> '[^@]+@[^@]+\.[^/]+',
			'ip'		=> '\d{1,3}(\.\d{1,3}){3}',
			'id'		=> '[1-9][0-9]{1,24}',
			'page'		=> '[1-9][0-9]{0,3}',
			'alnum'		=> '[a-zA-Z0-9]+',
			'file'		=> '[^/]+\.[a-zA-Z0-9]+',
			'lang'		=> '[a-z]{2,3}(-[A-Z]{2,8})?'
		], 'json' );
		
		if ( empty( $new_patterns ) ) { return $this->type_patterns; }
		
		foreach ( $new_patterns as $name => $pattern ) {
			$esc	= \str_replace( '~', '\~', $pattern );
			$test	= @\preg_match( "~^{$esc}~", '' );
			if ( false === $test ) {
				throw new 
				\InvalidArgumentException(
					"Invalid regex pattern for type '{$name}'"
				);
			}
		}
		
		$this->type_patterns = \array_merge( $this->type_patterns, $new_patterns );
		return $this->type_patterns;
	}
	
	/**
	 *  Placeholder debris filter
	 *  
	 *  @param string	$url	Base matched path
	 *  @return string
	 */
	private function cleanup( string $url ) : string {
		// Remove leftover punctuation from optional placeholders
		$url	= \preg_replace( '#[-_.]+/#', '/', $url );	// Trailing before slash
		$url	= \preg_replace( '#/[-_.]+#', '/', $url );	// Leading after slash
		$url	= \preg_replace( '#[-_.]{2,}#', '-', $url );	// Collapse repeated
		
		// Normalize slashes
		$url	= \preg_replace( '#//+#', '/', $url );
		
		// Remove trailing slash unless root
		$url	= \rtrim( $url, '/' );
		if ( '' === $url ) { $url = '/'; }
		
		return $url;
	}
	
	/**
	 *  Build raw pattern into placeholder infused and parsed route
	 *  
	 *  @param string	$pattern	Raw pattern from configuration
	 *  @return string
	 */
	private function compile( string $pattern ) : string {
		$pattern = \rtrim( $pattern, '/' );
		if ( '' === $pattern ) { $pattern = '/'; }
		
		$place		= [];
		$pattern	= 
		\preg_replace_callback( 
			'/\{(\w+)(?::(\w+))?\}(\?)?/', 
			function ( $m ) use ( &$place ) {
				$key		= "__ROUTE_" . count( $place ) . "__";
				$place[$key]	= $m;
				
				return $key;
			},
			$pattern
		);
		
		$pattern	= \preg_quote( $pattern, '#' );
		$pats		= $this->patterns();
		foreach ( $place as $key => $m ) {
			
			[ $match, $name, $type, $opt ] = 
				$m + [ null, null, null, null ];
			
			$type		??= 'str';
			$opt		= ( '?' === $opt );
			
			$regex		= $pats[$type] ?? '[^/]+';
			$node		= "(?P<{$name}>{$regex})";
			
			$qkey		= \preg_quote( $key, '#' );
			$replace	= 
			\preg_match( '#/' . $qkey . '#', $pattern )  
				? ( $opt ? "(?:/{$node})?" : "/{$node}" )
				: ( $opt ? "(?:{$node})?" : "{$node}" );
			
			$pattern	= \str_replace( $key, $replace, $pattern );
		}
		
		return $pattern;
	}
	
	/**
	 *  Get the list of patterns from given route data
	 *  
	 *  @param array	$routes		Raw routes from configuration
	 *  @return array
	 */
	public function lookup( array $routes ) : array {
		$lookup	= [];
		foreach ( $routes as $route ) {
			if ( $route['name'] ) {
				$lookup[$route['name']] = $route;
			}
		}
		
		return $lookup;
	}
	
	/**
	 *  Reverse lookup the pattern from given route name while caching routes
	 *  
	 *  @param string	$name		Filtered route name lookup
	 *  @param array	$routes		Optional new list of routes
	 *  @return string
	 */
	private function url( string $name, array $params = [], ?array $routes = null ) : string {
		static $lookup;
		
		if ( null !== $routes || null === $lookup ) {
			$lookup = $this->lookup( $routes ?? $this->routes );
		}
		
		if ( !isset( $lookup[$name] ) ) {
			throw new 
			\RuntimeException( "Unknown route name : {$name}" );
		}
		
		$pattern = $lookup[$name]['pattern'];
		
		// Extract placeholders
		\preg_match_all( 
			'/\{(\w+)(?::(\w+))?\}(\?)?/', 
			$pattern, 
			$matches, 
			\PREG_SET_ORDER
		);
		
		foreach ( $matches as $m ) {
			[ $full, $key, $type, $opt ] = 
				$m + [ null, null, null, null ];
			
			$opt	= ( '?' === $opt );
			
			if ( \array_key_exists( $key, $params ) ) {
				// Replace placeholder with value
				$value		= $params[$key];
				$pattern	= \str_replace( $full, $value, $pattern );
			} else {
				if ( $opt ) {
					// Remove optional placeholder
					$pattern = \str_replace( $full, '', $pattern );
				} else {
					throw new 
					\RuntimeException( 
						"Missing required parameter: {$key}" 
					);
				}
			}
		}
		
		return $this->cleanup( $pattern );
	}
	
	/**
	 *  Basic pattern type converter
	 *  
	 *  @param string	$pattern	Raw pattern segment
	 *  @param array	$params		Passed down URL parameters to extend
	 *  @return array
	 */
	private function cast_param( string $pattern, array $params ) : array {
		\preg_match_all( 
			'/\{(\w+)(?::(\w+))?\}\??/', 
			$pattern, 
			$matches, 
			\PREG_SET_ORDER 
		);
		
		foreach ( $matches as $m ) {
			[ $match, $name, $type ]	= $m + [ null, null, null ];
			$type				??= 'str';
			
			if ( !\array_key_exists( $name, $params ) ) { continue; }
			
			$value				= $params[$name];
			$params[$name]			= 
			match( $type ) {
				'int'		=> ( int ) $value,
				'bool'		=> 
				\filter_var(
					$value, 
					\FILTER_VALIDATE_BOOL, 
					\FILTER_NULL_ON_FAILURE
				) ?? false,
				
				default		=> $value
			};
		}
		
		return $params;
	}
	
	private function handle( 
		callable|string		$handler, 
		string			$pattern, 
		array			$params 
	) : mixed {
		// Class based method via Class@method
		if ( \is_string( $handler ) && \str_contains( $handler, '@' ) ) {
			[ $class, $method ]	= \explode( '@', $handler );
			
			$instance = $this->container->get( $class );
			return $instance->$method( $this->cast_param( $pattern, $params ) );
		}
		
		// Class based method via [Class::class, method]
		if ( \is_array( $handler ) ) {
			[ $class, $method ] = $handler;
			
			$instance = $this->container->get( $class );
			return $instance->$method( $this->cast_param( $pattern, $params ) );
		}
		
		// Direct object callable
		if ( \is_string( $handler ) && \class_exists( $handler ) ) {
			$instance = $this->container->get( $handler );
			return $instance( $this->cast_param( $pattern, $params ) );
		}
		
		// Built-in
		if ( \is_string( $handler ) && \function_exists( $handler ) ) {
			$ref = new \ReflectionFunction( $handler );
			
			return $ref->getNumberOfParameters() === 0
				? $handler()
				: $handler( $this->cast_param( $pattern, $params ) );
		}
		
		// Closure type
		if ( \is_callable( $handler ) ) {
			return $handler( $this->cast_param( $pattern, $params ) );
		}
		
		throw new 
		\RuntimeException( 'Invalid route handler' );
	}
	
	// TODO: Process and filter third-party handlers
	private function middleware( array $mw ) : void {}
	
	/**
	 *  Scan routes to handle request
	 *  
	 *  @param string	$method		Current request method
	 *  @param string	$path		Cleaned request path
	 */
	private function handle_request( string $method, string $path ) : mixed {
		foreach ( $this->routes as $route ) {
			if ( 0 !== \strcasecmp( $route['method'], $method ) ) { continue; }
			
			$pattern	= \rtrim( $route['pattern'], '/' );
			$regex		= '#^' . $this->compile( $pattern ) . '$#';
			if ( !\preg_match( $regex, $path, $m ) ) { continue; }
			
			$params		=
			\array_filter(
				$m,
				fn( $key ) => !\is_int( $key ),
				\ARRAY_FILTER_USE_KEY
			);
			
			foreach ( $route['middleware'] as $mw ) {
				$this->middleware( $mw );
			}
			
			return $this->handle( $route['handler'], $pattern, $params ) ?? null;
		}
	}
	
	/**
	 *  Configure session and cookie settings
	 */
	public function session_dispatch( HookRegistry $registry ) : void {
		$registry->run( 'session.cookie.config' );
		$registry->run( 'session.handler.register', true );
		$registry->run( 'session.start', true );
		$registry->run( 'session.validate', true );
		$registry->run( 'request.authorize', true );
		$registry->run( 'session.cookie_write', true );
	}
	
	/**
	 *  Full page caching
	 */
	public function cache_dispatch( HookRegistry $registry ) : void {
		$request = $registry->values( 'request' );
		if ( !$request instanceof Request ) { return; }
		
		$registry->run( 'cache.lookup', true, [ 
			'method'	=> $request->effective_method,
			'realm'		=> $request->host,
			'uri'		=> $request->uri
		] );
	}
	
	/**
	 *  Send to routes
	 */
	public function route_dispatch( HookRegistry $registry ) : void {
		$request = $registry->values( 'request' );
		if ( !$request instanceof Request ) { return; }
		
		$method	= $request->effective_method ?? 'get';
		$uri	= \rtrim( $request->uri, '/' ) ?: '/';
		
		$result	= $this->handle_request( $method, $uri ) ?? null;
		if ( null !== $result ) { return; }
		
		// Fallback run not found
		$registry->run( 'error.not_found', false, [ 'uri' => $uri ] );
	}
	
	public function dispatch() : void {
		$registry	= $this->container->get( HookRegistry::class );
		
		// Request lifecycle
		$registry->run( 'request.init' );
		if ( empty( $registry->values( 'request_valid' ) ) ) {
			$registry->run( 'response' );
			return;
		}
		
		// Other request stages
		$registry->run( 'request.context' );
		$registry->run( 'request.finalize', true );
		
		// Optional intercept entry for E.G. firewall plugins
		$registry->run( 'request.finalize.filter' );
		
		// Sessions
		$this->session_dispatch( $registry );
		if ( !empty( $registry->values( 'response_ready' ) ) ) {
			$registry->run( 'response' );
			return;
		}
		
		// Static file check
		$registry->run( 'request.static' );
		if ( !empty( $registry->values( 'response_ready' ) ) ) {
			$registry->run( 'response' );
			return;
		}
		
		// Caching
		$this->cache_dispatch( $registry );
		
		// Dispatch route
		$this->route_dispatch( $registry );
		
		// Ful or partial as requested by routes
		if ( !$registry->values( 'response_ready' ) ) {
			$registry->run( 'cache.insert' );
		}
		
		$registry->run( 'response' );
	}
}


/**
 *  @class TODO: Future use
 */
#[Attribute( Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE )]
class ServiceProvider {
	public function __construct(
		public readonly string	$abstract,
		public readonly string	$concrete
	) {}
}

/**
 *  @class TODO: Future use
 */
#[Attribute( Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE )]
class PluginMiddleware {
	public function __construct(
		public readonly string|array $middleware
	) {}
}

/**
 *  @class Main plugin attribute
 */
#[Attribute( Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE )]
class Plugin {
	public function __construct(
		public readonly	string		$name,
		public readonly string		$description	= '',
		public		int		$priority	= 0,
		public readonly Info		$info
	) {}
}

/**
 *  @class Find and load plugins
 */
final class PluginDiscovery {
	
	/**
	 *  @var array<string> Ignored classnames
	 */
	private			array	$skipped	= [];
	
	/**
	 *  @var array<string> Already loaded plugins
	 */
	private			array	$plugins	= [];
	
	/**
	 *  Enabled plugins
	 */
	private 		array	$enabled	= [];
	
	/**
	 *  @var string Scan directory for plugin storage (from config)
	 */
	private readonly	string	$plugin_dir;
	
	/**
	 *  Discovery constructor
	 *  
	 *  @param Config	$config	Configuration settings
	 *  @param Log		$log	Event logger
	 *  @param Router	$router	Request path router
	 *  @param HookLoader	$hooks	Event hook loader
	 */
	public function __construct(
		public readonly Config		$config,
		public readonly Logger		$logger,
		public readonly Router		$router,
		public readonly HookLoader	$hooks
	) {
		$this->plugin_dir	= $this->config->defaults( 'plugin_dir' );
		$this->enabled		= $this->config->setting( 'plugins_enabled', [], 'array' );
	}
	
	public static function create( ?Container $container = null ) {
		$container	??= Container::instance();
		$logger		= $container->get( Logger::class );
		$config		= $container->get( Config::class );
		$router		= $container->get( Router::class );
		$hooks		= $container->get( HookLoader::class );
		
		return new static( $config, $logger, $router, $hooks );
	}
	
	/**
	 *  Add plugin routes, if any
	 *  
	 *  @param array	$plugin		Discovered plugin route data
	 */
	private function routes( array $plugin ) {
		foreach ( $plugin['routes'] as $route ) {
			$this->router->add( [
				'pattern'	=> $route->pattern,
				'method'	=> $route->method,
				'handler'	=> $route->handler,
				'middleware'	=> $route->middleware
			] );
		}
	}
		
	public function discover( string|array $info ) : void {
		$class	= \is_array( $info ) 
			? $info['class'] ?? ''
			: $info;
		
		if ( empty( $class ) ) { return; }
		if ( isset( $this->skipped[$class] ) ) { return; }
		
		// TODO: Limit to whitelist by 'plugins_enabled' setting in config
		/*
		if ( !\in_array( $class, $this->enabled, true ) ) {
			$this->skipped[$class] = true;
			return; 
		}
		*/
		
		if ( !\class_exists( $class ) ) { 
			$this->skipped[$class] = true;
			return;
		}
		
		$ref	= new \ReflectionClass( $class );
		
		// Not a viable plugin?
		if ( 
			$ref->isAbstract()		|| 
			$ref->isInternal()		|| 
			!$ref->getAttributes( Plugin::class ) 
		) { 
			$this->skipped[$class] = true;
			return; 
		}
		
		$attrs	= $ref->getAttributes( Plugin::class );
		$meta	= $attrs[0]->newInstance();
		$name	= Sanitize::spaces( Sanitize::escape_text( $meta->name ) );
		
		// Duplicate plugin name?
		if ( isset( $this->plugins[$name] ) ) {
			$this->logger->error( "Plugin {$name} already exists" );
			return;
		}
		
		// Names must be safe to use anywhere
		if ( 0 !== \strcmp( $name, $meta->name ) ) {
			$this->logger->error( "Invalid characters in plugin {$name}" );
			return;
		}
		
		$raw	= $ref->getAttributes( Info::class ) ?: null;
		$plugin	= [
			'class'		=> $class,
			'meta'		=> $meta,
			'info'		=> $raw ? $raw[0]->newInstance() : new Info(),
			'middleware'	=> [],
			'routes'	=> $this->router->discovery->discover( $class ),
			'providers'	=> []
		];
		
		// Register plugin hooks, if any
		$this->hooks->from_ref_class( $ref );
		
		// TODO: Needs a lot more work to be useful
		foreach ( $ref->getAttributes( PluginMiddleware::class ) as $attr ) {
			$plugin['middleware'][] = $attr->newInstance()->middleware;
		}
		
		// TODO: Ditto
		foreach ( $ref->getAttributes( ServiceProvider::class ) as $attr ) {
			$plugin['providers'][] = $attr->newInstance();
		}
		$this->plugins[$name] = $plugin;
	}
	
	public function classes( array $info ) : void {
		foreach ( $info as $class ) {
			$this->discover( $class );
		}
		
		// Resort by plugin priority
		\uasort(
			$this->plugins,
			fn( $a, $b ) => $a['meta']->priority <=> $b['meta']->priority
		);
	}
	
	/**
	 *  Load plugins from current script, optionally other folders
	 *  
	 *  @param bool		$explore	Branch into other folders, defaults to false
	 */
	public function autoload( bool $explore = false ) : void {
		// Preload locally declared plugins
		$this->classes( \get_declared_classes() );
		
		// Skip traversing directories
		if ( !$explore ) { return; }
		
		// Move on to directory classes
		$files		= Finder::in( $this->plugin_dir );
		$plugins	= 
		\array_filter(
			$files,
				fn( $info ) => null !== $info['class']
		);
		$this->classes( $plugins );
	}
	
	/**
	 *  Initialize plugin system
	 *  
	 *  @param bool		$run	Autoload and initialize each plugin (default)
	 */
	public function init( bool $run = true ) : void {
		$this->autoload();
		
		// Load only?
		if ( !$run ) { return; }
		
		foreach ( $this->plugins as $plugin ) {
			$class	= $plugin['class'];
			$meta	= $plugin['meta'];
			$ref	= new \ReflectionClass( $class );
			
			try {
				$args	= [];
				$cstor	= $ref->getConstructor();
				$params	= $cstor->getParameters();
				
				foreach ( $params as $param ) {
					$type = $param->getType();
					$name = $param->getName();
					
					if ( $type && $type instanceof \ReflectionNamedType ) {
						$pname = $type->getName();
						
						// Plugin constructor should have these
						$args[$name] = 
						match( $pname ) {
							Info::class		=> $plugin['info'],
							Plugin::class		=> $meta,
							Container::class	=> $this->container,
							default			=> null
						};
					}
				}
				
				// Pass on to plugin constructor
				$ref->newInstanceArgs( $args );
				
			} catch( \Throwable $e ) {
				$this->logger->error(
					"Plugin {$meta->name} failed initialization: " .
					$e->getMessage()
				);
			}
		}
	}
}


/**
 *  @enum Basic SQL Data types
 */
enum SchemaType {
	case INTEGER;
	case FLOAT;
	case BOOLEAN;
	case DATETIME;
	case UUID;
	case STRING;
	case JSON;
	case TEXT;
}

/**
 *  @enum Generated SQL field types
 */
enum SchemaFunction {
	// Time
	case CURRENT_TIMESTAMP;
	case CURRENT_DATE;
	case CURRENT_TIME;
	case NOW;
	
	// Unique
	case UUID;
	case RANDOM;
}

/**
 *  @enum Column sort collation
 */
enum SchemaCollate {
	case CASE_SENSITIVE;
	case CASE_INSENSITIVE;
	case NATURAL;
}

/**
 *  @enum Trigger response action
 */
enum SchemaRefAction : string {
	case SET_DEFAULT	= 'SET DEFAULT';
	case SET_NULL		= 'SET NULL';
	case NO_ACTION		= 'NO ACTION';
	case RESTRICT		= 'RESTRICT';
	case CASCADE		= 'CASCADE';
}

/**
 *  @class SQL query index
 */
#[Attribute( Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE )]
final class SchemaIndex {
	
	/**
	 *  Index constructor
	 *  
	 *  @param string	$name		Index label ( must be unique )
	 *  @param array	$columns	Column name for single index or list for compound indexes
	 *  @param bool		$is_unique	Declare non-repeating values ( in the same columns ),
	 *  @param string	$where		Conditional or partial index 
	 */
	public function __construct(
		public readonly string	$name,
		public readonly array	$columns,
		public readonly bool	$is_unique	= false,
		public readonly ?string $where		= null
	) {}
}

/**
 *  @class Object table
 */
#[Attribute( Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE )]
final class SchemaObject {
	/**
	 *  Schema object constructor
	 *  
	 *  @param string	$name		Database table name
	 *  @param string	$database	Anchor database
	 *  @param string	$without_rowid	Special SQLite case
	 */
	public function __construct( 
		public readonly string	$name,
		public readonly ?string	$database	= null,
		public readonly ?bool	$without_rowid	= null
	) {}
}

/**
 *  @class Object field collation
 */
#[Attribute( Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE )]
final class SchemaCollation {
	public function __construct( public readonly SchemaCollate $collate ) {}
}

/**
 *  @class Table object property type
 *  @example 
 *  #[SchemaField( type: SchemaType::INTEGER, is_primary: true, auto_inc: true )]
 *  public int $post_id;
 *  
 *  #[SchemaField( 
 *  	type		: SchemaType::STRING,
 *  	is_nullable	: false,
 *  	collate		: SchemaCollate::CASE_INSENSITIVE
 *  )]
 *  public string $title;
 */
#[Attribute( Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE )]
class SchemaField {
	public function __construct(
		public readonly SchemaType	$type,
		public readonly bool		$is_primary	= false,
		public readonly bool		$auto_inc	= false,
		public readonly bool		$is_nullable	= true,
		public readonly bool		$is_unique	= false,
		public readonly ?string		$check		= null,
		public readonly mixed		$default_value	= null,
		public readonly ?SchemaCollate	$collate	= null,
		public readonly ?string		$comment	= null
	) {}
}

/**
 *  @class Composite capable table primary key
 */
#[Attribute( Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE )]
final class SchemaPrimaryField extends SchemaField {
	public function __construct( public readonly SchemaType $type ) {
		parent::__construct(
			type 		: $type,
			is_primary	: true,
			is_nullable	: false
		);
	}
}

/**
 *  @class Unique field value per table
 */
#[Attribute( Attribute::TARGET_PROPERTY )]
final class SchemaUniqueField extends SchemaField {
	public function __construct( public readonly SchemaType $type ) {
		parent::__construct(
			type 		: $type,
			is_primary	: false,
			is_nullable	: false,
			is_unique	: true
		);
	}
}

/**
 *  @class Auto-incrementing integer special case (non-composite)
 *  @example 
 *  #[SchemaAutoPrimaryField]
 *  public int $post_id;
 */
#[Attribute( Attribute::TARGET_PROPERTY )]
final class SchemaAutoPrimaryField extends SchemaField {
	public function __construct() {
		parent::__construct(
			type 		: SchemaType::INTEGER,
			is_primary	: true,
			auto_inc	: true,
			is_nullable	: false
		);
	}
}

/**
 *  @class Row created stamp field
 *  @example 
 *  #[SchemaCreatedAtField]
 *  public string $created_at;
 */
#[Attribute( Attribute::TARGET_PROPERTY )]
final class SchemaCreatedAtField extends SchemaField {
	public function __construct() {
		parent::__construct(
			type		: SchemaType::DATETIME,
			is_nullable	: false,
			default_value	: SchemaExpression::current_timestamp()
		);
	}
}

/**
 *  @class Last updated stamp field
 *  @example 
 *  #[SchemaUpdatedAtField]
 *  public string $updated_at;
 */
#[Attribute( Attribute::TARGET_PROPERTY )]
final class SchemaUpdatedAtField extends SchemaField {
	public function __construct() {
		parent::__construct(
			type		: SchemaType::DATETIME,
			is_nullable	: false,
			default_value	: SchemaExpression::current_timestamp()
		);
	}
}

/**
 *  @class Nested content counter property
 *  @example 
 *  #[SchemaCounterField]
 *  public int $reply_count;
 */
#[Attribute( Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE )]
final class SchemaCounterField extends SchemaField {
	public function __construct() {
		parent::__construct(
			type		: SchemaType::INTEGER,
			is_nullable	: false,
			default_value	: 0
		);
	}
}

/**
 *  @class JSON encoded text
 *  @example 
 *  #[SchemaJsonField]
 *  public string $settings;
 */
#[Attribute( Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE  )]
final class SchemaJsonField extends SchemaField {
	public function __construct( string $default = '{}' ) {
		parent::__construct(
			type		: SchemaType::JSON,
			is_nullable	: false,
			default_value	: $default
		);
	}
}

/**
 *  @example 
 *  #[SchemaUuidPrimaryField]
 *  public string $uuid;
 */
#[Attribute( Attribute::TARGET_PROPERTY )]
final class SchemaUuidPrimaryField extends SchemaField {
	public function __construct() {
		parent::__construct(
			type		: SchemaType::UUID,
			is_primary	: true,
			is_nullable	: false,
			default_value	: SchemaExpression::uuid()
		);
	}
}

/**
 *  @class Foreign key field
 *  @example
 *  #[SchemaForeignField( table: 'posts', column: 'post_id', on_delete: SchemaRefAction::CASCADE )]
 *  public int $parent_id;
 */
#[Attribute( Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE )]
final class SchemaForeignField {
	public function __construct(
		public readonly string			$table,
		public readonly string			$column,
		public readonly ?SchemaRefAction	$on_update = null,
		public readonly ?SchemaRefAction	$on_delete = null
	) {}
}

/**
 *  @class Table field foreign key configuration
 */
final class SchemaForeignKey {
	/**
	 *  Foreign key constructor
	 *  
	 *  @param string|SchemaColumn	$column		Target column in the designated table
	 *  @param SchemaTable		$ref_table	Referenced foreign table name
	 *  @param string|SchemaColumn	$ref_column	Referenced foreign column name	
	 *  @param SchemaRefAction	$on_update	Update trigger action
	 *  @param SchemaRefAction	$on_delete	Delete trigger action
	 */
	public function __construct(
		public readonly string|SchemaColumn	$column,
		public readonly SchemaTable		$ref_table,
		public readonly string|SchemaColumn	$ref_column,
		public readonly ?SchemaRefAction	$on_update	= null,
		public readonly ?SchemaRefAction	$on_delete	= null
	) {}
}

/**
 *  @interface Trigger baseline type
 */
interface SchemaTrigger {}

/**
 *  @class Meta field last updated helper
 */
final class TouchTrigger implements SchemaTrigger {
	public function __construct( 
		public readonly SchemaForeignKey	$foreign_key,
		public readonly string			$target_column	= 'updated_at' 
	) {}
}

/**
 *  @class Nested content counter increment/decrement helper
 */
final class CounterTrigger implements SchemaTrigger {
	public function __construct(
		public readonly SchemaForeignKey	$foreign_key,
		public readonly string			$target_column	= 'child_count'
	) {}
}

/**
 *  @class Everything else not fitting into counters or updated triggers
 */
final class CustomTrigger implements SchemaTrigger {
	/**
	 *  Custom trigger constructor
	 *  
	 *  @param array<string, string> $sql	Array of SQL in driver name as key and SQL in string value format
	 */
	public function __construct( public readonly array $sql ) {}
}

/**
 *  @class Auto-set default values on row creation or modification
 */
final class SchemaExpression {
	
	public function __construct( public readonly SchemaFunction $function ) {}
	
	/**
	 *  Common type helpers
	 */
	
	/**
	 *  @return self With current timestamp, usually int(eger) type
	 */
	public static function current_timestamp() : self {
		return new self( SchemaFunction::CURRENT_TIMESTAMP );
	}
	
	/**
	 *  @return self Same as timestamp, but with UTC string
	 */
	public static function now() : self {
		return new self( SchemaFunction::NOW );
	}
	
	/**
	 *  @return self With randomly generated alphanumeric string
	 */
	public static function random() : self {
		return new self( SchemaFunction::RANDOM );
	}
	
	/**
	 *  @return self Formatted random UUID V4 (non-incremental)
	 */
	public static function uuid() : self {
		return new self( SchemaFunction::UUID );
	}
	
	/**
	 *  Everything else
	 *  
	 *  @return self
	 */
	public static function from( SchemaFunction $function ) : self {
		return new self( $function );
	}
}

/**
 *  @class Database field
 */
final class SchemaColumn {
	
	/**
	 *  @var SchemaType Column data type
	 */
	public ?SchemaType	$data_type	= null;
	
	/**
	 *  @var bool Is a primary key/identity
	 */
	public bool		$is_primary	= false;
	
	/**
	 *  @var bool Can be an empty/null value
	 */
	public bool		$is_nullable	= true;
	
	/**
	 *  @var string Default literal value
	 */
	public mixed		$default_value	= null;
	
	/**
	 *  @var bool Auto-increment (must be integer type)
	 */
	public bool		$is_autoinc	= false;
	
	/**
	 *  @var bool Unique constraint
	 */
	public bool		$is_unique	= false;
	
	/**
	 *  @var string Column index collation
	 */
	public ?SchemaCollate	$collate	= null;
	
	/**
	 *  @var string Column annotations
	 */
	public ?string		$comment	= null;
	
	/**
	 *  @var string Check value constraint
	 */
	public ?string		$check		= null;
	
	/**
	 *  @var array Allowed values
	 */
	public ?array		$enumerate	= null;
	
	public function __construct( public readonly string $name ) {}
	
	/**
	 *  Set column as primary key
	 */
	public function primary() : self { 
		$this->is_primary	= true; 
		$this->is_nullable	= false; 
		return $this; 
	}
	
	/**
	 *  Can no longer be null
	 */
	public function required() : self {
		$this->is_nullable	= false; 
		return $this;
	}
	
	/**
	 *  Enable auto-increment and turn off null default
	 */
	public function autoincrement() : self {
		$this->is_autoinc	= true;
		$this->is_nullable	= false;
		return $this;
	}
	
	/**
	 *  Unique column value per table
	 */
	public function unique() : self {
		$this->is_unique	= true;
		return $this;
	}
	
	/**
	 *  Get currently set data type or null
	 *  
	 *  @return string|null
	 */
	public function get_type() : ?string { return $this->data_type; }
	
	public function set_type( SchemaType $data_type ) : self {
		if ( null !== $this->data_type ) { 
			throw new 
			\RuntimeException( "Redefinition of column type" );
		}
		
		$this->data_type	= $data_type;
		return $this; 
	}
	
	public function set_default( mixed $value ) : self {
		$this->default_value	= $value;
		return $this;
	}
	
	public function set_collate( SchemaCollate $collate ) : self {
		$this->collate		= $collate;
		return $this;
	}
	
	public function set_check( string $expr ) : self {
		$this->check		= $expr;
		return $this;
	}
	
	public function set_enum( array $values ) : self {
		$this->enumerate	= $values;
		return $this;
	}
	
	public function set_comment( string $comment ) : self {
		$this->comment		= $comment;
		return $this;
	}
}

/**
 *  @class Database table
 */
final class SchemaTable {
	/**
	 *  @var array<SchemaColumn> List of columns on creation
	 */
	private array	$columns		= [];
	
	/**
	 *  @var array<SchemaIndex> Query optimization
	 */
	private array	$indexes		= [];
	
	/**
	 *  @var array<SchemaTrigger> On insert/update/delete actions
	 */
	private array $triggers			= [];

	/**
	 *  @var array<SchemaForeignKey> Inter table/column relationships
	 */
	private array	$foreign_keys		= [];
	
	/**
	 *  @var bool This only applies to SQLite
	 */
	private bool	$without_rowid		= false;
	
	/**
	 *  @var string Table annotations
	 */
	public ?string		$comment	= null;
	
	public function __construct( public readonly string $name ) {}
	
	public function add_column( string $name ) : SchemaColumn {
		if ( isset( $this->columns[$name] ) ) {
			throw new
			\RuntimeException( "Column add: Column {$name} already exists" );
		}
		
		return $this->columns[$name] = new SchemaColumn( $name );
	}
	
	/**
	 *  Get snapshot of all registered columns
	 *  
	 *  @return array
	 */
	public function get_columns() : array { return $this->columns; }
	
	/**
	 *  Get specific column by name, if set
	 *  
	 *  @param string	$name	Case-sensitive column label
	 */
	public function get_column( string $name ) : ?SchemaColumn { 
		return $this->columns[$name] ?? null;
	}
	
	/**
	 *  Get list of columns designated as primary keys (composite helper)
	 *  
	 *  @return array<SchemaColumn>
	 */
	public function get_primary_columns() : array {
		return \array_filter(
			$this->columns,
			fn( SchemaColumn $c ) => $c->is_primary
		);
	}
	
	/**
	 *  Add query index
	 */
	public function add_index( 
		string		$name, 
		string|array	$columns, 
		bool		$is_unique	= false,
		?string		$where		= null 
	) : SchemaIndex {
		if ( isset( $this->indexes[$name] ) ) {
			throw new
			\RuntimeException( "Index add: Index {$name} already exists" );
		}
		
		return $this->indexes[$name]	= 
			new SchemaIndex( $name, ( array ) $columns, $is_unique );
	}
	
	/**
	 *  ON UPDATE/DELETE triggers for individual tables
	 *  
	 *  @param SchemaTrigger	$trigger	Field modifier
	 */
	public function add_trigger( SchemaTrigger $trigger ) : SchemaTrigger {
		// TODO: Multi-level triggers for views etc...
		return $this->triggers[]	= $trigger;
	}
	
	/**
	 *  Get stored indexes in array format
	 *  
	 *  @return array<SchemaIndex>
	 */
	public function get_indexes() : array { return $this->indexes; }
	
	/**
	 *  Get stored triggers in array format
	 *  
	 *  @return array<SchemaTrigger>
	 */
	public function get_triggers() : array { return $this->triggers; }
	
	/**
	 *  Add table reference
	 *  
	 *  @param SchemaForeignKey	$key		Other table reference (table must already exist)
	 */
	public function add_foreign_key( SchemaForeignKey $key ) : self {
		$column			= 
		$key->column instanceof SchemaColumn 
			? $key->column->name
			: $key->column;
		
		if ( !isset( $this->columns[$column] ) ) {
			throw new
			\RuntimeException( 
				"Foreign key add: Column {$column} does not exist" 
			);
		}
		
		$this->foreign_keys[]	= $key;
		return $this;
	}
	
	public function get_foreign_keys() : array { return $this->foreign_keys; }
	
	public function get_foreign_key( string $column ) : ?SchemaForeignKey {
		$check	= false;
		
		foreach ( $this->foreign_keys as $fk ) {
			$check = 
			$fk->ref_column instanceof SchemaColumn  
				? $fk->ref_column->name === $column
				: $fk->ref_column === $column;
			
			if ( $check ) { return $fk; }
		}
		
		return null;
	}
	
	public function is_without_rowid() : bool {
		return $this->without_rowid;
	}
	
	/**
	 *  This has no effect on databases other than SQLite
	 */
	public function without_rowid() : self {
		$this->without_rowid	= true;
		return $this;
	}
	
	public function set_comment( string $comment ) : self {
		$this->comment		= $comment;
		return $this;
	}
}

/**
 *  @class Database object to SQL construct
 */
final class Schema {
	
	/**
	 *  List of tables in this database
	 *  
	 *  @var array<SchemaTable>
	 */
	private array	$tables		= [];
	
	/**
	 *  Storage relative SQL file path
	 */
	private ?string	$sql_file	= null;
	
	public function __construct() {}
	
	public function add_table( string $name ) : SchemaTable {
		if ( isset( $this->tables[$name] ) ) {
			throw new
			\RuntimeException( "Table {$name} already exists" );
		}
		
		return $this->tables[$name] = new SchemaTable( $name );
	}
	
	public function get_tables() : array {
		return $this->tables;
	}
	
	public function set_file( string $sql_file ) : void {
		$this->sql_file	= $sql_file;
	}
	
	// TODO: Save to $sql_file path in storage
	public function save() : void {}
}

/**
 *  @class Validate schema for collisions and type conflicts (this won't catch logic errors)
 */
final class SchemaValidator {
	
	/**
	 *  @var array<string> Error storage
	 */
	private array $errors	= [];
	
	public function __construct( public readonly string $driver ) {}
	
	private function error( string $message ) : void {
		$this->errors[]	= $message;
	}
	
	public function validate( Schema $schema ) : void {
		$this->errors	= [];
		
		foreach ( $schema->get_tables() as $table ) {
			$this->validate_table( $table );
		}
		
		if ( $this->errors ) {
			throw new 
			\RuntimeException( \implode( "\n", $this->errors ) );
		}
	}
	
	private function validate_table( SchemaTable $table ) : void {
		$columns = $table->get_columns();
		if ( empty( $columns ) ) {
			$this->error( "Table {$table->name} has no columns" );
			return;
		}
		
		foreach ( $columns as $column ) {
			$this->validate_column( $table, $column );
		}
		
		$this->validate_indexes( $table );
		$this->validate_foreign_keys( $table );
	}
	
	private function validate_column( SchemaTable $table, SchemaColumn $column ) : void {
		if ( null === $column->data_type ) {
			$this->error( 
				"Table {$table->name}, column {$column->name}: " . 
				"missing type" 
			);
			return;
		}
		
		if ( $column->is_autoinc && SchemaType::INTEGER !== $column->data_type ) {
			$this->error( 
				"Table {$table->name}, column {$column->name}: " . 
				"autoincrement requires integer type" 
			);
		}
		
		if ( $column->is_autoinc && !$column->is_primary ) {
			$this->error(
				"Table {$table->name}, column {$column->name}: " . 
				"autoincrement column must be primary key"
			);
		}
		
		if ( 
			null !== $column->enumerate	&& 
			[] === $column->enumerate 
		) {
			$this->error( 
				"Table {$table->name}, column {$column->name}: " . 
				"enum requires at least one value" );
		}
		
		if (
			null !== $column->enumerate	&& 
			count( $column->enumerate ) !== 
				count( \array_unique( $column->enumerate ) )
		) {
			$this->error(
				"Table {$table->name}, column {$column->name}: " . 
				"enum contains duplicate values"
			);
		}
		
		if (
			null !== $column->enumerate 	&& 
			SchemaType::STRING !== $column->data_type
		) {
			$this->error( 
				"Table {$table->name}, column {$column->name}: " . 
				"enum values require SchemaType::STRING" 
			);
		}
		
		if (
			null		!== $column->enumerate	&& 
			null		!== $column->check	&& 
			'sqlite'	=== $this->driver
		) {
			$this->error(
				"Table {$table->name}, column {$column->name}: " . 
				"SQLite requires CHECK constraint for enumerate, overlap detected"
			);
		}
	}
	
	private function validate_indexes( SchemaTable $table ) : void {
		$columns = $table->get_columns();
		
		foreach ( $table->get_indexes() as $index_name => $index ) {
			if ( !$index->columns ) {
				$this->error( 
					"Table {$table->name}, index {$index_name}: " . 
					"contains no columns" 
				);
				continue;
			}
			
			foreach ( $index->columns as $column ) {
				if ( !isset( $columns[$column] ) ) {
					$this->error( 
						"Table {$table->name}, index {$index_name}: " . 
						"column {$column} does not exist" 
					);
				}
			}
		}
	}
	
	private function validate_foreign_keys( SchemaTable $table ) : void {
		$columns = $table->get_columns();
		foreach ( $table->get_foreign_keys() as $fk ) {
			$column = 
			$fk->column instanceof SchemaColumn 
				? $fk->column->name
				: ( string ) $fk->column;
			
			if ( !isset( $columns[$column] ) ) {
				$this->error( 
					"Table {$table->name}: foreign key column " . 
					"{$column} does not exist" 
				);
			}
		}
	}
}

/**
 *  @class Compiles SQL schema with database driver-appropriate syntax
 */
final class SchemaCompiler {
	
	/**
	 *  @var bool True of schema driver supports WHERE clause partial indexes
	 */
	private bool $partial_idx;
	
	public function __construct( public readonly string $driver ) {}
	
	/**
	 *  Quote table names, columns etc... when neded
	 */
	private function q_ident( string $name ) : string {
		return match( $this->driver ) {
			'mysql'		=> "`{$name}`",
			'sqlite',
			'pgsql'		=> "\"{$name}\"",
			default		=>
			throw new 
			\RuntimeException( "Unsupported driver {$this->driver}" )
		};
	}
	
	/**
	 *  Translate to SQLite-specific column data type when given schema type
	 */
	private function sqlite_type( SchemaType $type ) : string {
		return match( $type ) {
			SchemaType::INTEGER	=> 'INTEGER',
			SchemaType::FLOAT	=> 'REAL',
			SchemaType::BOOLEAN	=> 'INTEGER',
			SchemaType::DATETIME,
			SchemaType::STRING,
			SchemaType::UUID,
			SchemaType::JSON,
			SchemaType::TEXT	=> 'TEXT'
		};
	}
	
	private function mysql_type( SchemaType $type ) : string {
		return match( $type ) {
			SchemaType::INTEGER	=> 'INT',
			SchemaType::FLOAT	=> 'FLOAT',
			SchemaType::BOOLEAN	=> 'BOOLEAN',
			SchemaType::DATETIME	=> 'DATETIME',
			SchemaType::UUID	=> 'CHAR( 36 )',
			SchemaType::STRING	=> 'VARCHAR( 255 )',
			SchemaType::JSON	=> 'JSON',
			SchemaType::TEXT	=> 'TEXT'
		};
	}
	
	private function pgsql_type( SchemaType $type ) : string {
		return match( $type ) {
			SchemaType::INTEGER	=> 'INTEGER',
			SchemaType::FLOAT	=> 'DOUBLE PRECISION',
			SchemaType::BOOLEAN	=> 'BOOLEAN',
			SchemaType::DATETIME	=> 'TIMESTAMP',
			SchemaType::UUID	=> 'UUID',
			SchemaType::STRING	=> 'VARCHAR( 255 )',
			SchemaType::JSON	=> 'JSONB',
			SchemaType::TEXT	=> 'TEXT'
		};
	}
	
	/**
	 *  Set primary key in-field if this is auto-increment
	 *  
	 *  @param array<SchemaColumn>	$columns	List of fields
	 */
	private function has_inline_pk( array $columns ) : bool {
		foreach ( $columns as $column ) {
			if ( $column->is_autoinc && 'sqlite' === $this->driver ) { 
				return true; 
			}
		}
		
		return false;
	}
	
	/**
	 *  Check if the set driver supports partial indexes
	 */
	private function supports_partial_idx() : bool {
		$this->partial_idx ??= \in_array( $this->driver, [ 'sqlite', 'pgsql' ], true );
		return $this->partial_idx;
	}
	
	private function compile_expression( SchemaExpression $expr ) : string {
		
		return match( $expr->function ) {
			SchemaFunction::CURRENT_TIMESTAMP	=> 'CURRENT_TIMESTAMP',
			SchemaFunction::CURRENT_DATE		=>
			match( $this->driver ) {
				'pgsql',
				'mysql'		=> 'CURRENT_DATE()',
				'sqlite'	=> "date()"
			},
			
			SchemaFunction::CURRENT_TIME		=>
			match( $this->driver ) {
				'pgsql',
				'mysql'		=> 'CURRENT_TIME()',
				'sqlite'	=> 'current_time',
				
				default =>
				throw new \RuntimeException( "Unsupported driver {$this->driver}" )
			},
			
			SchemaFunction::NOW			=> 
			match( $this->driver ) {
				'pgsql'			=> 'EXTRACT( EPOCH FROM NOW() )::BIGINT',
				'mysql'			=> "UNIX_TIMESTAMP()",
				'sqlite'		=> "strftime( '%s','now' )",
				default			=> 
				throw new 
				\RuntimeException( "Unsupported DB driver: {$this->driver}" )
			},
			
			SchemaFunction::UUID			=>
			match( $this->driver ) {
				'pgsql'  => 'uuidv4()',
				'mysql'  => '( UUID() )',
				'sqlite' => 
				"lower(
					hex( randomblob( 4 ) ) || '-' || 
					hex( randomblob( 2 ) ) || '-' || 
					'4' || substr( hex( randomblob( 2 ) ), 2 ) || '-' || 
					substr( 'AB89', 1 + ( abs( random() ) % 4 ) , 1 )  ||
					substr( hex( randomblob( 2 ) ), 2 ) || '-' || 
					hex( randomblob( 6 ) )
				)",
				
				default =>
				throw new \RuntimeException( "Unsupported driver {$this->driver}" )
			},
			
			SchemaFunction::RANDOM			=> 
			match( $this->driver ) {
				'pgsql'			=> 'substr( md5( random()::text ), 1, 16 )',
				'mysql'			=> 'SUBSTR( MD5( RAND() ), 1, 16 )',
				'sqlite'		=> 'lower( hex( randomblob( 16 ) ) )',
				default			=> 
				throw new 
				\RuntimeException( "Unsupported DB driver: {$this->driver}" )
			},
			
			default					=> 
			throw new 
			\RuntimeException( 'Unknown schema expression' )
		};
	}
	
	private function compile_type( SchemaColumn $column ) : string {
		return match( $this->driver ) {
			'sqlite'	=> $this->sqlite_type( $column->data_type ),
			'mysql'		=> $this->mysql_type( $column->data_type ),
			'pgsql'		=> $this->pgsql_type( $column->data_type ),
			default		=> 
			throw new 
			\RuntimeException( "Unsupported DB driver: {$this->driver}" )
		};
	}
	
	private function compile_inline_pk( SchemaColumn $column ) : ?string {
		// Not autoincrement? Not an inline primary key
		if ( !$column->is_autoinc ) { return null; }
		
		return match( $this->driver ) {
			'sqlite'	=> 'PRIMARY KEY AUTOINCREMENT',
			'mysql'		=> 'PRIMARY KEY AUTO_INCREMENT',
			'pgsql'		=> 'GENERATED BY DEFAULT AS IDENTITY',
			
			default		=> 
			throw new 
			\RuntimeException( "Unsupported DB driver: {$this->driver}" )
		};
	}
	
	private function compile_nullable( SchemaColumn $column ) : ?string {
		return !$column->is_nullable ? 'NOT NULL' : null;
	}
	
	private function compile_unique( SchemaColumn $column ) : ?string {
		return $column->is_unique ? 'UNIQUE' : null;
	}
	
	private function compile_value( mixed $value ) : mixed {
		return match( true ) {
			( $value instanceof SchemaExpression )	=> 
				$this->compile_expression( $value ),
			
			\is_string( $value )			=> 
				"'" . \str_replace( "'", "''", $value ) . "'",
			
			\is_bool( $value )			=> 
				$value ? '1' : '0',
			
			default					=> ( string ) $value
		};
	}
	
	/**
	 *  Set a default value on field creation
	 *  
	 *  @param SchemaColumn	$column		Database field
	 *  @return mixed
	 */
	private function compile_default( SchemaColumn $column ) : mixed {
		return !\in_array( $column->default_value, [ null, '' ] )
			? 'DEFAULT ' . $this->compile_value( $column->default_value )
			: null;
	}
	
	private function compile_trg_target( string|SchemaColumn $trigger ) : string {
		return $trigger->target_column instanceof SchemaColumn
			? $trigger->target_column->name
			: ( string ) $trigger->target_column;
	}
	
	private function compile_check( SchemaColumn $column ) : ?string {
		if ( null === $column->check ) { return null; }
		
		$expr	= 
		\str_replace( 'value', $this->q_ident( $column->name ), $column->check );
		return "CHECK ( {$expr} )";
	}
	
	private function compile_collate( SchemaColumn $column ) : ?string {
		if ( null === $column->collate ) { return null; }
		
		return match( $column->collate ) {
			SchemaCollate::CASE_INSENSITIVE	=> 
			match( $this->driver ) {
				'pgsql'		=> '',
				'mysql'		=> 'COLLATE utf8mb4_0900_ai_ci',
				'sqlite'	=> 'COLLATE NOCASE'
			},
			
			SchemaCollate::CASE_SENSITIVE	=>
			match( $this->driver ) {
				'pgsql'		=> 'COLLATE "C"',
				'mysql'		=> 'COLLATE utf8mb4_0900_bin',
				'sqlite'	=> 'COLLATE BINARY'
			},
			
			SchemaCollate::NATURAL	=>
			match( $this->driver ) {
				'pgsql', 'sqlite'
						=> '',
				'mysql'		=> 'COLLATE utf8mb4_0900_ai_ci'
			},
			
			default		=> 
			throw new 
			\RuntimeException( "Unsupported collation" )
		};
	}
	
	private function compile_index( SchemaTable $table, SchemaIndex $index ) : string {
		$columns	= \implode( ', ', $index->columns );
		$unique		= $index->is_unique ? 'UNIQUE ' : '';
		$sql		= 
		"CREATE {$unique}INDEX {$index->name} " .
			"ON {$table->name} ({$columns})";
		
		// Add partial where supported
		if ( null !== $index->where && $this->supports_partial_idx() ) {
			$sql .= " WHERE {$index->where}";
		}
		
		return "{$sql};";
	}
	
	private function compile_indexes( SchemaTable $table ) : array {
		$sql = [];
		foreach ( $table->get_indexes() as $name => $index ) {
			$sql[]	= $this->compile_index( $table, $index );
		}
		
		return $sql;
	}
	
	private function compile_column( SchemaColumn $column ) : string {
		// Name and type
		$parts		= 
		[ $this->q_ident( $column->name ), $this->compile_type( $column ) ];
		
		$parts[]	= $this->compile_inline_pk( $column );
		$parts[]	= $this->compile_nullable( $column );
		$parts[]	= $this->compile_unique( $column );
		$parts[]	= $this->compile_default( $column );
		$parts[]	= $this->compile_check( $column );
		$parts[]	= $this->compile_collate( $column );
		
		$parts		= \array_filter( $parts, fn( $p ) => $p !== null );
		$sql		= \implode( ' ', $parts );

		// Prefix any comments
		return null === $column->comment
			? $sql
			: "\n-- {$column->comment}\n" . $sql;
	}
	
	private function compile_where( array $columns ) : string {
		return \implode( 
			' AND ', 
			\array_map(
				fn( SchemaColumn $column ) => "{$column->name} = NEW.{$column->name}", 
				$columns
			)
		);
	}
	
	private function compile_fk_column( SchemaForeignKey $fk ) : string {
		$column			= 
		$fk->column instanceof SchemaColumn
			? $fk->column->name
			: $fk->column;
		
		$ref_column		= 
		$fk->ref_column instanceof SchemaColumn
			? $fk->ref_column->name
			: $fk->ref_column;
		
		$sql		=
		"FOREIGN KEY ({$column}) " .
			"REFERENCES {$fk->ref_table->name} ({$ref_column})";
		
		if ( null !== $fk->on_delete ) { $sql .= "\n\tON DELETE {$fk->on_delete->value}"; }
		if ( null !== $fk->on_update ) { $sql .= "\n\tON UPDATE {$fk->on_update->value}"; }
		return $sql;
	}
	
	private function compile_touch_trigger_sqlite( 
		SchemaTable	$table, 
		TouchTrigger	$trigger 
	) : string {
		$fk		= $trigger->foreign_key;
		$name		= $fk->ref_table->name;
		$target		= $this->compile_trg_target( $trigger );
		
		return "
	CREATE TRIGGER trg_{$table->name}_{$name}_{$target}
	AFTER UPDATE ON {$this->q_ident( $table->name )}
	FOR EACH ROW
	BEGIN
		UPDATE {$this->q_ident( $name )}
			SET {$this->q_ident( $target )} = CURRENT_TIMESTAMP
			WHERE {$this->q_ident( $fk->column )} = 
				NEW.{$this->q_ident( $fk->ref_column )};
	END;";
	}
	
	private function compile_touch_trigger_mysql( 
		SchemaTable	$table, 
		TouchTrigger	$trigger 
	) : string {
		$fk		= $trigger->foreign_key;
		$name		= $fk->ref_table->name;
		$target		= $this->compile_trg_target( $trigger );
		
		return "
	DELIMITER $$
	CREATE TRIGGER trg_{$table->name}_{$name}_{$target}
	AFTER UPDATE ON {$this->q_ident( $table->name )}
	FOR EACH ROW
	BEGIN
		UPDATE {$this->q_ident( $name )}
			SET {$this->q_ident( $target )} = CURRENT_TIMESTAMP
			WHERE {$this->q_ident( $fk->column )} = 
				NEW.{$this->q_ident( $fk->ref_column )};
	END;$$
	DELIMITER ;";
	}
	
	private function compile_touch_trigger_pgsql( 
		SchemaTable	$table, 
		TouchTrigger	$trigger 
	) : string {
		$fk		= $trigger->foreign_key;
		$name		= $fk->ref_table->name;
		$target		= $this->compile_trg_target( $trigger );
		
		$function	= "fn_touch_{$table->name}_{$name}_{$target}";
		
		return "
	CREATE OR REPLACE FUNCTION {$function}()
	RETURNS TRIGGER
	LANGUAGE plpgsql
	AS \$\$
	BEGIN
		UPDATE {$this->q_ident( $name )}
			SET {$this->q_ident( $target )} = CURRENT_TIMESTAMP
			WHERE {$this->q_ident( $fk->column )} = 
				NEW.{$this->q_ident( $fk->ref_column )};
	RETURN NEW;
	END;
	\$\$;
	
	CREATE TRIGGER trg_{$table->name}_{$name}_{$target}
	AFTER UPDATE ON {$this->q_ident( $table->name )}
	FOR EACH ROW
	EXECUTE FUNCTION {$function}();";
	}
	
	private function compile_touch_trigger( 
		SchemaTable	$table, 
		TouchTrigger	$trigger 
	) : string {
		return match( $this->driver ) {
			'sqlite'	=> $this->compile_touch_trigger_sqlite( $table, $trigger ),
			'mysql'		=> $this->compile_touch_trigger_mysql( $table, $trigger ),
			'pgsql'		=> $this->compile_touch_trigger_pgsql( $table, $trigger ),
		};
	}
	
	private function compile_counter_trigger_sqlite( 
		SchemaTable	$table, 
		CounterTrigger	$trigger 
	) : string {
		$fk		= $table->get_foreign_key( $trigger->foreign_key );
		$parent		= $fk->ref_table->name;
		$child		= $table->name;
		$target		= $this->compile_trg_target( $trigger );
		
		$parent_key	= $fk->ref_column;
		$child_key	= $fk->column;
		
		return "
	CREATE TRIGGER trg_inc_{$child}_{$target}
	AFTER INSERT ON {$child}
	FOR EACH ROW
	BEGIN
		UPDATE {$parent} SET {$target} = {$target} + 1
			WHERE {$parent_key} = NEW.{$child_key};
	END;
	
	CREATE TRIGGER trg_dec_{$child}_{$target}
	AFTER DELETE ON {$child}
	FOR EACH ROW
	BEGIN
		UPDATE {$parent} SET {$target} = {$target} - 1
			WHERE {$parent_key} = OLD.{$child_key};
	END;";
	}
	
	private function compile_counter_trigger_mysql(
		SchemaTable	$table, 
		CounterTrigger	$trigger 
	) : string {
		$fk		= $table->get_foreign_key( $trigger->foreign_key );
		$parent		= $fk->ref_table->name;
		$child		= $table->name;
		$target		= $this->compile_trg_target( $trigger );
		
		$parent_key	= $fk->ref_column;
		$child_key	= $fk->column;
		
		return "
	DELIMITER $$
	CREATE TRIGGER trg_inc_{$child}_{$parent}_{$target}
	AFTER INSERT ON {$this->q_ident( $child )}
	FOR EACH ROW
	BEGIN
		UPDATE {$this->q_ident( $parent )} 
			SET {$this->q_ident( $target )} = {$target} + 1
			WHERE {$this->q_ident( $parent_key )} = 
				NEW.{$this->q_ident( $child_key )};
	END;$$
	DELIMITER ;
	
	DELIMITER $$
	CREATE TRIGGER trg_dec_{$child}_{$parent}_{$target}
	AFTER DELETE ON {$this->q_ident( $child )}
	FOR EACH ROW
	BEGIN
		UPDATE {$this->q_ident( $parent )} 
			SET {$this->q_ident( $target )} = {$target} - 1
			WHERE {$this->q_ident( $parent_key )} = 
				NEW.{$this->q_ident( $child_key )};
	END;$$
	DELIMITER ;";
	}
	
	private function compile_counter_trigger_pgsql( 
		SchemaTable	$table, 
		CounterTrigger	$trigger 
	) : string {
		$fk		= $table->get_foreign_key( $trigger->foreign_key );
		$parent		= $fk->ref_table->name;
		$child		= $table->name;
		$target		= $this->compile_trg_target( $trigger );
		
		$parent_key	= $fk->ref_column;
		$child_key	= $fk->column;
		
		$fn_inc		= "fn_inc_{$table->name}_{$child}_{$target}";
		$fn_dec		= "fn_dec_{$table->name}_{$child}_{$target}";
		
		return "
	CREATE OR REPLACE FUNCTION {$fn_inc}()
	RETURNS TRIGGER
	LANGUAGE plpgsql
	AS \$\$
	BEGIN
		UPDATE {$this->q_ident( $parent )}
			SET {$this->q_ident( $target )} = {$target} + 1
			WHERE {$this->q_ident( $parent_key )} = 
				NEW.{$this->q_ident( $child_key )};
	RETURN NEW;
	END;
	\$\$;
	
	CREATE OR REPLACE FUNCTION {$fn_dec}()
	RETURNS TRIGGER
	LANGUAGE plpgsql
	AS \$\$
	BEGIN
		UPDATE {$this->q_ident( $parent )}
			SET {$this->q_ident( $target )} = {$target} - 1
			WHERE {$this->q_ident( $parent_key )} = 
				OLD.{$this->q_ident( $child_key )};
	RETURN NEW;
	END;
	\$\$;
	
	CREATE TRIGGER trg_inc_{$child}_{$target}
	AFTER INSERT ON {$this->q_ident( $child )}
	FOR EACH ROW
	EXECUTE FUNCTION {$fn_inc}();
	
	CREATE TRIGGER trg_dec_{$child}_{$target}
	AFTER DELETE ON {$this->q_ident( $child )}
	FOR EACH ROW
	EXECUTE FUNCTION {$fn_dec}();";
	}
	
	private function compile_counter_trigger( 
		SchemaTable	$table, 
		TouchTrigger	$trigger 
	) : string {
		return match( $this->driver ) {
			'sqlite'	=> $this->compile_counter_trigger_sqlite( $table, $trigger ),
			'mysql'		=> $this->compile_counter_trigger_mysql( $table, $trigger ),
			'pgsql'		=> $this->compile_counter_trigger_pgsql( $table, $trigger ),
		};
	}
	
	private function compile_custom_trigger( 
		SchemaTable	$table, 
		CustomTrigger	$trigger 
	) : string {
		return $trigger->sql[ $this->driver ] ?? 
			throw new 
			\RuntimeException( "Custom trigger not defined for {$this->driver}" );
	}
	
	private function compile_triggers( SchemaTable $table ) : string {
		$sql	= [];
		foreach ( $table->get_triggers() as $trigger ) {
			$stmt	= 
			match( true ) {
				$trigger instanceof TouchTrigger =>
					$this->compile_touch_trigger( $table, $trigger ),
				
				$trigger instanceof CounterTrigger =>
					$this->compile_counter_trigger( $table,	$trigger ),
				
				$trigger instanceof CustomTrigger =>
					$this->compile_custom_trigger( $table, $trigger ),
			};
			$sql	= [ ...$sql, ( array ) $stmt ];
		}
		return \implode( "\n\n", $sql );
	}
	
	private function compile_table( SchemaTable $table ) : string {
		$parts		= [];
		$columns	= $table->get_columns();
		foreach ( $columns as $column ) {
			$parts[] = $this->compile_column( $column );
		}
		
		$pk = \array_filter( $columns, fn( SchemaColumn $c ) => $c->is_primary );
		
		// Avoid table-level PK when auto-increment already emitted PRIMARY KEY
		if ( $pk && !$this->has_inline_pk( $pk ) ) {
			$names = \array_map( fn( SchemaColumn $c ) => $c->name, $pk );
			$parts[] = 'PRIMARY KEY ( ' . \implode( ', ', $names ) . ' )';
		}
		
		foreach ( $table->get_foreign_keys() as $fk ) {
			$parts[] = $this->compile_fk_column( $fk );
		}
		
		$name	= 
		\in_array( $this->driver, [ 'sqlite', 'pgsql' ], true )
			? $this->q_ident( $table->name )
			: $table->name;
		
		$sql	= null === $table->comment ? "\n" : "\n-- {$table->comment}\n";
		$sql	.= 
		"CREATE TABLE IF NOT EXISTS {$name} (\n" .
			"\t" . \implode( ",\n\t", $parts ) . "\n)";
		
		// Unique to SQLite
		if ( 'sqlite' === $this->driver && $table->is_without_rowid() ) {
			$sql .= ' WITHOUT ROWID';
		}
		
		if ( 'mysql' === $this->driver ) {
			$sql .= ' ENGINE=InnoDB DEFAULT CHARSET=utf8';
		}
		
		$sql .= ";\n";
		$sql .= $this->compile_triggers( $table );
		
		return  $sql;
	}
	
	/**
	 *  Build schema into SQL string
	 *  
	 *  @return array
	 */
	public function compile( Schema $schema ) : array {
		$check	= new SchemaValidator( $this->driver );
		$check->validate( $schema );
		
		$sql	= [];
		foreach ( $schema->get_tables() as $table ) {
			$sql[]	= $this->compile_table( $table );
		}
		
		return $sql;
	}
}

/**
 *  @class Class object to schema format helper
 */
class SchemaDiscovery {
	
	public function __construct( private readonly Container $container ) {}
	
	/**
	 *  Set core column properties with matching instance attributes
	 *  
	 *  TODO: Attribute filter
	 */
	private function prepare_column( 
		SchemaField	$instance, 
		SchemaColumn	$column 
	) : void {
		
		if ( $instance->is_primary ) { $column->primary(); }
		if ( $instance->auto_inc ) { $column->autoincrement(); }
		if ( !$instance->is_nullable ) { $column->required(); }
		if ( $instance->is_unique ) { $column->unique(); }
		if ( null !== $instance->default_value ) {
			$column->set_default( $instance->default_value );
		}
		
		if ( null !== $instance->collate ) {
			$column->set_collate( $instance->collate );
		}
		
		if ( null !== $instance->check ) {
			$column->set_check( $instance->check );
		}
		
		if ( null !== $instance->comment ) {
			$column->set_comment( $instance->comment );
		}
	}
	
	/**
	 *  Class property to table column discovery
	 */
	private function discover_fields( 
		SchemaTable		$table, 
		\ReflectionClass	$ref 
	) : void {
		
		foreach ( $ref->getProperties() as $property ) {
			$properties	= 
			$property->getAttributes(
				SchemaField::class,
				\ReflectionAttribute::IS_INSTANCEOF
			);
			
			if ( !$properties ) { continue; }
			
			$name		= $property->getName();
			$attribute	= $properties[0];

			$instance	= $attribute->newInstance();
			$column		= 
			$table
				->add_column( $name )
				->set_type( $instance->type );
			
			$this->prepare_column( $table, $property );
			
			// Special case updated_at needs a trigger
			if ( $instance instanceof SchemaUpdatedAtField ) {
				$table->add_trigger( new TouchTrigger( $name ) );
			}
		}
	}
	
	/**
	 *  Class attribute to table index discovery
	 */
	private function discover_indexes( 
		SchemaTable		$table, 
		\ReflectionClass	$ref 
	) : void {
		
		foreach ( $ref->getAttributes( SchemaIndex::class ) as $attribute ) {
			$index = $attribute->newInstance();
			$table->add_index(
				name		: $index->name,
				columns		: ( array ) $index->columns,
				is_unique	: $index->is_unique,
				where		: $index->where ?? null
			);
		}
	}
	
	/**
	 *  Class to table discovery
	 */
	public function discover( Schema $schema, mixed $class ) {
		
		$ref	= new \ReflectionClass( $class );
		
		$attrs	= 
		$ref->getAttributes( 
			SchemaObject::class, 
			ReflectionAttribute::IS_INSTANCEOF 
		);
		
		if ( !$attrs ) {
			throw new 
			\RuntimeException( "Class {$ref->getName()} is missing #[SchemaObject]" );
		}
		
		$attr	= $attrs[0]->newInstance();
		$table	= $schema->add_table( $attr->name );
		
		// Apply columns
		$this->discover_fields( $table, $ref );
		
		// Apply table indexes
		$this->discover_indexes( $table, $ref );
	}
}


/**
 *  @class Database installation metadata
 */
#[SchemaObject( name : 'schema_meta', database : '*' )]
#[SchemaIndex( name : 'idx_schema_created', columns : 'created_at' )]
final class SchemaVersion {
	
	#[SchemaField(
		type		: SchemaType::STRING,
		is_primary	: true,
		is_nullable	: false
	)]
	public string	$version;
	
	#[SchemaCreatedAtField]
	public string	$created_at;
	
	#[SchemaField( type : SchemaType::TEXT )]
	public ?string	$comments	= null;
}

/**
 *  @class Maintenance metadata auto-generated tables and columns
 */
#[SchemaObject( name : 'maintenance_meta', database : '*' )]
#[SchemaIndex( name : 'idx_maintenance_created', columns : 'updated_at' )]
final class SchemaMaintenanceMeta {
	
	#[SchemaAutoPrimaryField]
	public int	$maintenance_id;
	
	#[SchemaUpdatedAtField]
	public string	$updated_at;
	
	#[SchemaField(
		type		: SchemaType::JSON,
		is_nullable	: false,
		default_value	: '{}'
	)]
	public string	$settings	= '{}';
}


/**
 *  @class Database access
 */
final class Database extends Instance {
	
	/**
	 *  @var array<mixed> Saved database profiles
	 */
	private array $profiles		= [];
	
	/**
	 *  @var array<string, PDOStatement> Cache of prepared statements
	 */
	private array $stmt_cache	= [];
	
	/**
	 *  @var array<string, PDO> Running list of PDO connections
	 */
	private array $dbh		= [];
	
	/**
	 *  @var array<string> Limited list of supported databases
	 */
	public readonly array $supported;
	
	/**
	 *  @var int Maintenance frequency in number of days
	 */
	private int $maint;
	
	/**
	 *  Database constructor
	 *  
	 *  @param Config	Configuration settings
	 *  @param Log		Event logger
	 */
	public function __construct(
		public readonly Config	$config,
		public readonly Logger	$logger
	) {
		$this->supported	= [ 'pgsql', 'sqlite', 'mysql' ];
		$this->maint		??= 
		\defined( 'DB_MAINT' ) 
			? \constant( 'DB_MAINT' )
			: 7;
	}
	
	public static function create( ?Container $container = null ) : static {
		$container	??= Container::instance();
		$logger		= $container->get( Logger::class );
		$config		= $container->get( Config::class );
		
		return new static( $config, $logger );
	}
	
	/**
	 *  Helper to turn a range of input values into an IN() parameter
	 *  
	 *  @example Parameters for [value1, value2] become "IN (:paramIn_0, :paramIn_1)"
	 *  
	 *  @param array	$params		PDO Named parameters sent back
	 *  @param array	$vals		Keyed data
	 *  @param string	$prefix		SQL Prepended fragment prefix
	 *  @param string	$prefix		SQL Appended fragment suffix
	 *  @return string
	 */
	public static function params_in( 
		array		&$params, 
		array		$vals, 
		string		$prefix		= 'IN (', 
		string		$suffix		= ')'
	) : string {
		$i =	0;
		foreach ( $vals as $idx => $value ) {
			$key		= ":param_{$i}";
			$params[$key]	= $value;
			$i++;
		}
		return $prefix . \implode( ',', \array_keys( $params ) ) . $suffix;
	}
	
	/**
	 *  Helper to populate optional parameters with equivalent named parameters
	 *  
	 *  @param array	$params		Key-value pairs with keys matching table field names
	 *  @param bool		$is_insert	Format as insert if true
	 *  @return string
	 */
	public static function params_sql( array $params, bool $is_insert ) : string {
		$sql	= '';
	
		// Skip null properties
		$params	= \array_filter( $params, fn( $v ) => !\is_null( $v ) );
		
		// Insert mode
		if ( $is_insert ) {
			$sql .= '( ';
			foreach( $params as $k => $v ) {
				$sql .= "{$k}, ";
			}
			$sql = \trim( $sql, ', ' ) . ' ) VALUES ( ';
			foreach( $params as $k => $v ) {
				$sql .= ":{$k}, ";
			}
			return \trim( $sql, ', ' ) . ' )';
		}
		
		// Update mode
		foreach( $params as $k => $v ) {
			$sql .= "{$k} = :{$k}, ";
		}
		
		return \trim( $sql, ', ' );
	}
	
	/**
	 *  Get or create cached PDO Statements
	 *  
	 *  @param PDO		$dbh	Database connection
	 *  @param string	$sql	Query string or statement
	 *  @return mixed
	 */
	public function statement( ?\PDO $dbh, string $sql ) {
		if ( empty( $dbh ) && empty( $sql ) ) {
			\array_map( 
				static function( $v ) { return null; }, 
				$this->stmt_cache
			);
			return null;
		}
		
		$key = \hash( 'sha1', \spl_object_id( $dbh ) . ':' . $sql );
		
		if ( isset( $this->stmt_cache[$key] ) ) {
			return $this->stmt_cache[$key];
		}
		
		try {
			$stmt			= $dbh->prepare( $sql );
			$this->stmt_cache[$key]	= $stmt;
			return $stmt;
			
		} catch ( \PDOException $e ) {
			$this->logger->error( 
				"Failed to prepare statement with {$sql}: {$e->getMessage()}" 
			);
			
			throw new 
			\RuntimeException( "Database statement preparation failed" );
		}
	}
	
	/**
	 *  Execute prepared statement
	 *  
	 *  @param PDOStatement		$stmt		Prepared statement
	 *  @param array		$params		Any prepared values in [':param' => value ] format
	 *  @param string		$context	Execution context data
	 *  @return bool				True on success
	 */
	public function exec_stmt( \PDOStatement $stmt, array $params, string $context ) : bool {
		try {
			$result = 
			count( $params ) > 0
				? $stmt->execute( $params ) 
				: $stmt->execute();
			
			$this->logger->debug( $context );
			return $result;
			
		} catch( \Throwable $e ) {
			$trace	= \debug_backtrace();
			$func	= $trace[1]['function']		?? 'global scope';
			$file	= $trace[1]['file']		?? 'unknown file';
			$line	= $trace[1]['line']		?? 'unknown line';
			$this->logger->error(
				"Error in exec_stmt: {$context} — {$e->getMessage()} " .
				"called by {$func} on line {$line} in {$file}"
			);
			
			throw new 
			\RuntimeException( "Error executing PDO statement" );
		}
		
		return false;
	}
	
	/**
	 *  Execute larger SQL statements
	 *  
	 *  @param PDO		$dbh		PDO Database handle
	 *  @param string	$sql		SQL statement block
	 *  @param string	$context	Execution metadata info
	 *  @return bool
	 */
	public function exec_batch( \PDO $dbh, string $sql, string $context = 'Batch SQL' ) : bool {
		if ( empty( trim( $sql ) ) ) {
			$this->logger->warn( "Empty SQL passed to exec_batch" );
			return false;
		}
		
		try {
			$dbh->beginTransaction();
			$dbh->exec( $sql );
			$dbh->commit();
			$this->logger->debug( $context );
			return true;
	
		} catch ( \PDOException $e ) {
			$dbh->rollBack();
			
			$this->logger->error( 
				"Batch execution failed for SQL " . 
					\mb_substr( $sql, 0, 100 ) . 
					": {$e->getMessage()}"
			);
			
			throw new 
			\RuntimeException( "Error executing PDO statement" );
		}
		
		return false;
	}
	
	/**
	 *  Get PDO attribute info from given handle
	 *  
	 *  @param PDO		$dbh		PDO Database handle
	 *  @param int		$attribute	PDO attribute constant
	 *  @param mixed	$default	Optional default value
	 *  @return mixed
	 */
	private function get_property( \PDO $dbh, int $attribute, $default = null ) : mixed {
		try {
			$value = $dbh->getAttribute( $attribute );
			return ( false !== $value && null !== $value ) ? $value : $default;
			
		} catch ( \PDOException $e ) {
			$this->logger->warn( "Failed to get PDO attribute {$attribute}: {$e->getMessage()}" );
			return $default;
		}
	}
	
	/**
	 *  Try to get current PDO database driver name, defaults to 'unknown'
	 *  
	 *  @param PDO		$dbh		PDO Database handle
	 *  @return string
	 */
	public function get_driver( \PDO $dbh ) : string {
		$driver = $this->get_property( $dbh, \PDO::ATTR_DRIVER_NAME );
		if ( null === $driver ) {
			$this->logger->warn( "Unable to determine DB driver" );
			return 'unknown';
		}
		
		if ( !\in_array( $driver, $this->supported, true ) ) {
			$this->logger->warn( "Unsupported DB driver: {$driver}" );
		}
		
		return \strtolower( $driver );
	}
	
	/**
	 *  SQL Timestamps format helper for comparisons
	 *  
	 *  @param PDO		$dbh		PDO Database handle
	 *  @return string
	 */
	public function now_unix( \PDO $dbh, ?string $column = null ) : string {
		$driver	= $this->get_driver( $dbh );
		$column	??= 'now';
		$column	= \preg_replace( '/^[\w_]/', '', $column );
		
		return match( $driver ) {
			'sqlite'		=> "strftime( '%s','now' )",
			'mysql','pgsql'		=> "UNIX_TIMESTAMP()",
			//'sqlsrv'		=> "DATEDIFF(second, '1970-01-01', GETUTCDATE())"
			default			=> 
				throw new 
				\RuntimeException( "Unsupported DB driver: {$driver}" )
		};
	}
	
	/**
	 *  SQL Datetime format helper
	 *  
	 *  @param PDO		$dbh		PDO Database handle
	 *  @return string
	 */
	public function now_datetime( \PDO $dbh ) : string {
		$driver = $this->get_driver( $dbh );
		return match( $driver ) {
			'sqlite'		=> "datetime( 'now' )",
			'mysql','pgsql'		=> "NOW()",
			//'sqlsrv'		=> "GETUTCDATE()",
			default			=> 
				throw new 
				\RuntimeException( "Unsupported DB driver: {$driver}" )
		};
	}
	
	public function now_value( \PDO $dbh ) : string {
		$stmt = $dbh->query( "SELECT " . $this->now_datetime( $dbh ) );
		return $stmt ? $stmt->fetchColumn() : '';
	}
	
	public function sql_now_diff( \PDO $dbh, string $column = 'last_run' ) : string {
		$now	= $this->now_unix( $dbh );
		return \sprintf( "%s - %s", $now, $column );
	}
	
	/**
	 *  Generate SQL for a timestamp + TTL value for direct string insertion
	 */
	public function ttl_sql( \PDO $dbh, int $ttl ) : string {
		$driver = $this->get_driver( $dbh );
		return match( $driver ) {
			'sqlite'	=> "strftime( '%s','now' ) + {$ttl}",
			'mysql'		=> "UNIX_TIMESTAMP() + {$ttl}",
			'pgsql'		=> "EXTRACT(EPOCH FROM NOW())::bigint + {$ttl}",
			//'sqlsrv'	=> "DATEDIFF(second, '1970-01-01', GETUTCDATE()) + {$ttl}"
			default		=> 
				throw new 
				\RuntimeException( "Unsupported DB driver: {$driver}" )
		};
	}
	
	/**
	 *  Database profile settings from config JSON file
	 *  
	 *  @param PDO		$dbh		PDO Database handle
	 *  @param string	$profile	Database profile in config
	 *  @return array
	 */
	public function dbh_profile( \PDO $dbh, string $profile = 'main' ) : array {
		static $cache;
	
		// Load saved profile config
		$cache ??= $this->config->setting( 'db_profiles', [], 'json' );
		
		$config = $cache[$profile] ?? null;
		if ( !$config ) {
			$this->logger->error( "Unknown DB profile: {$profile}" );
			
			throw new 
			\InvalidArgumentException( "Unknown DB profile" );
		}
		
		// Gather connection metadata
		return [
			'profile'		=> $profile,
			'driver'		=> $this->get_driver( $dbh ),
			
			'server_version'	=> 
			$this->get_property( $dbh, \PDO::ATTR_SERVER_VERSION, 'unknown' ),
			
			'client_version'	=> 
			$this->get_property( $dbh, \PDO::ATTR_CLIENT_VERSION, 'unknown' ),
			
			'dsn'			=> $config['dsn']		?? null,
			'username'		=> $config['username']		?? null,
			'installed'		=> $config['installed'] 	?? false,
			'schema'		=> $config['schema']		?? null,
			'version'		=> $config['version']		?? null,
			'migrations'		=> $config['migrations']	?? null,
			'pre_exec'		=> $config['pre_exec']		?? [],
			'post_exec'		=> $config['post_exec']		?? []
		];
	}
	
	/**
	 *  PDO Connection attribute options
	 *  
	 *  @param array	$settings	Presets config settings
	 *  @return array
	 */
	private function get_options( array $settings ) : array {
		static $definitions	= [
			'ATTR_TIMEOUT'			=> \PDO::ATTR_TIMEOUT,
			'ATTR_DEFAULT_FETCH_MODE'	=> \PDO::ATTR_DEFAULT_FETCH_MODE,
			'ATTR_PERSISTENT'		=> \PDO::ATTR_PERSISTENT,
			'ATTR_EMULATE_PREPARES'		=> \PDO::ATTR_EMULATE_PREPARES,
			'ATTR_ERRMODE'			=> \PDO::ATTR_ERRMODE,
			'ATTR_CASE'			=> \PDO::ATTR_CASE,
			'ATTR_STRINGIFY_FETCHES'	=> \PDO::ATTR_STRINGIFY_FETCHES,
			'FETCH_ASSOC'			=> \PDO::FETCH_ASSOC,
			'ERRMODE_EXCEPTION'		=> \PDO::ERRMODE_EXCEPTION
		];
		
		if ( empty( $settings ) ) {
			// Set some basic defaults
			return [
				\PDO::ATTR_DEFAULT_FETCH_MODE	=> \PDO::FETCH_ASSOC,
				\PDO::ATTR_PERSISTENT		=> false,
				\PDO::ATTR_EMULATE_PREPARES	=> false,
				\PDO::ATTR_ERRMODE		=> \PDO::ERRMODE_EXCEPTION
			];
		}
		
		$options	= [];
		foreach ( $settings as $key => $value ) {
			if ( !isset( $definitions[$key] ) ) {
				continue;
			}
			
			$options[$definitions[$key]] = $definitions[$value] ?? $value;
		}
		return $options;
	}
	
	/**
	 *  Batch execute .sql file based on current database schema version
	 *  
	 *  @param PDO		$dbh		Database connection
	 *  @param string	$schema		Database installation schema file
	 *  @param string	$ver		Schema version
	 */
	private function batch_schema(
		\PDO		$dbh,
		string		$schema,
		string		$ver,
		string		$comment	= 'Database initialization with base tables',
		?string		$sql_file	= null
	) : void {
		static $sql	= 
		"INSERT INTO schema_meta ( version, comments, created_at )
			VALUES ( :version, :comment, CURRENT_TIMESTAMP )";
		
		$info		= \pathinfo( $schema );
		$sql_file	??= $info['dirname'] . '/' . $info['filename'] . '.sql';
		$sql_file	= \realpath( $sql_file );
		
		if ( !$sql_file || !\is_readable( $sql_file ) ) {
			$this->logger->error(
				"Invalid schema file: {$sql_file} for database: {$schema}"
			);
			
			throw new 
			\RuntimeException( "Invalid schema file for database" );
		}
		
		$found		= false;
		for ( $i = 0; $i < 3; $i++ ) { // Adapt to momentary IO glitches
			try {
				$found		= @\file_get_contents( $sql_file );
				if ( false !== $found ) { break; }
				
			} catch ( \Throwable $e ) {
				$this->logger->error(
					"Error getting SQL data from {$sql_file}. Retrying"
				);
				
				\usleep( 100000 );
				continue;
			}
		}
	
		// No schema file found
		if ( false === $found ) {
			$this->logger->error( "Failed to read schema file: {$sql_file}" );
			
			throw new
			\RuntimeException( "Unable to load schema file" );
		}
	
		// Nothing in schema file
		if ( empty( \trim( $found ) ) ) {
			$this->logger->error( "Schema file is empty: {$sql_file}" );
			
			throw new 
			\RuntimeException( "Schema file is empty" );
		}
		
		try {
			$dbh->beginTransaction();
			$dbh->exec( $found );
	
			// Only insert metadata if meta table is found
			if ( false !== \stripos( $found, 'create table schema_meta' ) ) {
				$this->exec_stmt( $this->statement( $dbh, $sql ), [
					':version'	=> $ver,
					':comment'	=> $comment
				], "Schema file {$sql_file}" );
			}
			
			$dbh->commit();
			
		} catch( \Throwable $e ) {
			$dbh->rollBack();
			$this->logger->error(
				"Error loading database schema file: {$sql_file} " .
				$e->getMessage() 
			);
	
			throw new 
			\RuntimeException( "Error loading database schema file" );
		}
	}
	
	/**
	 *  Database schema migration helper
	 *  
	 *  @param string $mi_dir Migration schema file location
	 *  @return iterable
	 */
	public function get_migrations( string $mi_dir ) : iterable {
		// No migrations set
		if ( !\is_dir( $mi_dir ) ) {
			$this->logger->debug( "Called get_migrations() with no migrations directory" );
			return [];
		}
		
		// Get all .sql files
		$files = \glob( $mi_dir . '/*.sql' );
		if ( !$files ) {
			$this->logger->debug( "No migration files found in {$mi_dir}" );
			return [];
		}
		
		// Extract version from filename
		foreach ( $files as $file ) {
			if ( \preg_match(
				'/(\d+\.\d+\.\d+(?:-[\w.-]+)?(?:\+[\w.-]+)?)/',
					$file, $match
			) ) {
				yield [ 'file' => $file, 'version' => $match[1] ];
			} else {
				$this->logger->debug(
					"Skipping file with no valid version: {$file} in {$mi_dir}"
				);
			}
		}
	}
	
	/**
	 *  Automatic database schema upgrades
	 *  
	 *  @param PDO		$dbh	Database connection
	 */
	private function migrate( \PDO $dbh, string $profile ) : void {
		// Get current schema version
		$curr_ver	= $dbh
			->query( "SELECT version FROM schema_meta ORDER BY created_at DESC LIMIT 1" )
			->fetchColumn() ?? '0.0.0';
		
		$mi_dir		= Storage::base() . '/migrations/' . $profile;
		$found		= $this->get_migrations( $mi_dir );
		$migrations	= [];
		foreach ( $found as $m ) {
			if ( \version_compare( $m['version'], $curr_ver ) <= 0 ) {
				$this->logger->debug(
					"Skipping migration {$m['version']} (current version is newer)"
				);
				continue;
			}
			$migrations[] = $m;
		}
		
		usort( $migrations, fn( $a, $b ) => 
			\version_compare( $a['version'], $b['version'] ) );
		
		// Apply migrations
		foreach ( $migrations as $m ) {
			try {
				$this->batch_schema( $dbh, $m['file'], $m['version'], "Applied migration from {$m['file']}" );
				$this->logger->info( "Migration {$m['version']} applied successfully" );
				
			} catch ( \Throwable $e ) {
				$this->logger->error( "Migration {$m['version']} from {$m['file']} failed: {$e->getMessage()}" );
				
				throw new 
				\RuntimeException( "Migration failed: {$m['version']}" );
			}
		}
	}
	
	/**
	 *  Run maintenance on selected database
	 *  
	 *  @param PDO		$dbh	Database connection
	 *  @param array 	$config	Maintenance settings
	 */
	private function maintenance( \PDO $dbh, array $config ) : void {
		static $sql	= 
		"SELECT settings FROM maintenance_meta
			WHERE id = ( SELECT MAX( id ) FROM maintenance_meta );";
		
		$maint		= $this->maint * 86400;
		$settings	= $dbh->query( $sql )->fetchColumn();
		
		if ( false === $settings ) {
			$this->logger->info( "No database maintenance settings found" );
			$settings	= '{ "last_maintenance" : 0 }'; // Fallback
		}
		
		// Since PHP 8.3
		if ( !\json_validate( $settings ) ) {
			$this->logger->error( "Error decoding maintenance settings" );
			return;
		}
		
		$info	= \json_decode( $settings, true );
		if ( false === $info || !\is_array( $info ) ) {
			$this->logger->error( "Invalid JSON in maintenance settings" );
			return;
		}
		
		$last_maint	= $info['last_maintenance'] ?? 0;
		$now		= time();
		
		// Skip if not needed
		if ( ( $now - $last_maint ) < $maint ) {
			$this->logger->debug( "Maintenance not required yet" );
			return;
		}
		
		$commands	= $config['maint_exec'] ?? [];
		if ( !\is_array( $commands ) || empty( $commands ) ) {
			$this->logger->warn( "No maintenance commands configured" );
			return;
		}
		
		foreach ( $commands as $cmd ) {
			try {
				$dbh->exec( $cmd );
				$this->logger->info( "Executed maintenance command: {$cmd}" );
			} catch ( \PDOException $e ) {
				$this->logger->error( "Maintenance command failed: {$cmd} — {$e->getMessage()}" );
			}
		}
		
		$new_settings	= \json_encode( [ 'last_maintenance' => $now ] );
		$insert_sql	=
		"INSERT INTO maintenance_meta ( settings )
			VALUES ( :settings )";
		
		$this->exec_stmt( $this->statement( $dbh, $insert_sql ), [
			':settings' => $new_settings
		], "Initiating database maintenance" );
		
		$this->logger->info( "Database maintenance completed" );
	}
	
	/**
	 *  Run callable with PDO transaction
	 *  
	 *  @param PDO		$dbh	Database connection
	 *  @param callable	$fn	Execution handler
	 *  @return mixed
	 */
	public function with_transaction( \PDO $dbh, callable $fn ) : mixed {
		try {
			$dbh->beginTransaction();
			$result	= $fn( $dbh );
			$dbh->commit();
			
			return $result;
			
		} catch ( \Throwable $e ) {
			if ( $dbh->inTransaction() ) {
				$dbh->rollBack();
			}
			
			$this->logger->error( "Error completing transaction via callable" );
			return false;
		}
	}
	
	/**
	 *  Create config profile-based PDO database connection
	 *  
	 *  @param string	$profile	Connection profile label in configuration
	 *  @param array	$new_profiles	Override connection profile
	 *  @return PDO
	 */
	public function get( string $profile = 'main', ?array $new_profiles = null ) : \PDO {
		if ( isset( $this->dbh[$profile] ) ) {
			return $this->dbh[$profile];
		}
		
		// Saved db profiles
		$this->profiles	??= $this->config->setting( 'db_profiles' );
		if ( !empty( $new_profiles ) ) {
			$this->profiles	= 
			\array_replace_recursive( $this->profiles, $new_profiles );
		}
		
		$config		= $this->profiles[$profile] ?? null;
		if ( null === $config ) {
			throw new 
			\InvalidArgumentException( "Unknown DB profile: {$profile}" );
		}
		
		$installed	= ( bool ) ( $config['installed'] ?? false );
		
		try {
			// Create a new PDO instance
			$dbh = new \PDO(
				$config['dsn'], 
				$config['username'], 
				$config['password'], 
				$this->get_options( $config['options'] ?? [] ) 
			);
			
			foreach ( $config['pre_exec'] ?? [] as $cmd ) {
				$dbh->exec( $cmd );
			}
			
			// Check if install scripts need to be run
			if ( !$installed ) {
				foreach ( $config['init_exec'] ?? [] as $cmd ) {
					$dbh->exec( $cmd );
				}
				
				// TODO: Discover table schema
				
				$this->batch_schema(
					$dbh, 
					$config['schema'], 
					$config['version'] ?? '1.0.0' 
				);
				
				// Database is now setup
				$config['installed'] = true;
				
				// Save changes to this profile
				$this->config->edit_db_profile( $profile, $config );
				$this->profiles[$profile] = $config;
				
			// Or run migrations instead
			} else {
				$this->migrate( $dbh, $config['migrations'] ?? [] );
			}
			
			foreach ( $config['post_exec'] ?? [] as $cmd ) {
				$dbh->exec( $cmd );
			}
			
			// Check and run maintenance
			$this->maintenance( $dbh, $config );
		} catch ( \PDOException $e ) {
			// Handle connection errors gracefully
			$this->logger->error( "Database connection failed: {$e->getMessage()}" );
			
			die( 'Unable to connect to database' );
		}
		
		$this->dbh[$profile] = $dbh;
		return $dbh;
	}
	
	/**
	 *  Helper to get the result from a successful statement execution
	 *  
	 *  @param PDO		$dbh	Database connection
	 *  @param PDOStatement	$stmt	PDO prepared statement
	 *  @param array	$params	Parameters
	 *  @param string	$rtype	Return type
	 *  @return mixed
	 */
	public function result(
		\PDO		$dbh,
		\PDOStatement	$stmt,
		array		$params		= [],
		string		$rtype		= ''
	) : mixed {
		$ok	= 
		$this->exec_stmt( 
			$stmt, $params, "Running result() with return type {$rtype}" 
		);
		
		if ( !$ok ) { return null; }
		
		return match( \strtolower( $rtype ) ) {
			// Query with array return
			'results'	=> $ok ? $stmt->fetchAll() : [], 
			
			// Insert with ID return
			'insert'	=> $ok ? $dbh->lastInsertId() : 0, 
			
			// Single column value
			'column'	=> $ok ? $stmt->fetchColumn() : '', 
			
			// Single row
			'row'		=> $ok ? $stmt->fetch() : null,
			
			// Success status
			default		=> $ok
		};
	}
	
	/**
	 *  Shared data execution routine
	 *  
	 *  @param string	$sql		Database SQL
	 *  @param string	$profile	Connection profile label in configuration
	 *  @param array	$params		Parameters
	 *  @param string	$rtype		Return type
	 *  @return mixed
	 */
	public function result_exec(
		string	$sql,
		string	$profile,
		array	$params		= [],
		string	$rtype		= ''
	) : mixed {
		$dbh	= $this->get( $profile );
		$stmt	= $this->statement( $dbh, $sql );
		$res	= $this->result( $dbh, $stmt, $params, $rtype );
		
		$stmt->closeCursor();
		return $res;
	}
	
	/**
	 *  Update or insert multiple database rows at once with single SQL
	 *  
	 *  @param string	$sql		Database SQL
	 *  @param string	$profile	Connection profile label in configuration
	 *  @param array	$batch		Collection of query parameters
	 *  @param string	$rtype		Return type
	 *  @return array			Result status
	 */
	public function batch_result_exec(
		string	$sql,
		string	$profile,
		array	$batch		= [],
		string	$rtype		= ''
	) : array {
		$dbh	= $this->get( $profile );
		$stmt	= $this->statement( $dbh, $sql );
		
		return $this->with_transaction( $dbh, function( \PDO $dbh ) use ( $stmt, $batch, $rtype ) {
			$res	= [];
			
			foreach( $batch as $params ) {
				$status	= $this->result( $dbh, $stmt, $params, $rtype );
				if ( null === $status ) {
					$stmt->closeCursor();
					break;
				}
				
				$res[]	= $status;
				$stmt->closeCursor();
			}
			return $res;
		} );
	}
	
	/**
	 *  Insert record into database and return last ID
	 *  
	 *  @param string	$sql		Database SQL insert
	 *  @param string	$profile	Connection profile label in configuration
	 *  @param array	$params		Parameters
	 *  @return int
	 */
	public function insert(
		string	$sql,
		string	$profile,
		array	$params
	) : int {
		$res	= $this->result_exec( $sql, $profile, $params );
		return empty( $res ) 
			? 0
			: ( \is_numeric( $res ) ? ( int ) $res : 0 );
	}
	
	/**
	 *  Create database update
	 *  
	 *  @param string	$sql		Database SQL update query
	 *  @param string	$profile	Connection profile label in configuration
	 *  @param array	$params		Query parameters (required)
	 *  @return bool			Update status
	 */
	public function update(
		string	$sql,
		string	$profile,
		array	$params		= []
	) : bool {
		return empty( $this->result_exec( $sql, $profile, $params ) ) 
			? false : true;
	}
}


/**
 *  Session state flag
 *  @enum
 */
enum SessionState {
	case Ready;
	case Opened;
	case Valid;
	case Expired;
	case NoUser;
	case NoSession;
	case NoData;
	case NoPrivilege;
	case Updated;
	case Refreshed;
	case Regenerated;
	case Destroyed;
	case Error;
	case None;
	case Other;
	
	/**
	 *  States to continue operations
	 */
	public function go() : bool {
		return match( $this ) {
			SessionState::Ready,
			SessionState::Opened,
			SessionState::Valid,
			SessionState::Updated,
			SessionState::Refreshed,
			SessionState::Regenerated	=> true,
			default				=> false
		};
	}
}


/**
 *  @class Session management hook runner
 */
class Sessions {
	
	/**
	 *  Session constructor
	 *  
	 *  @param HookRegistry		$hooks	Event runner
	 */
	public function __construct( private readonly HookRegistry $hooks ) {}
	
	/**
	 *  Run open hook
	 *  
	 *  @param string	$save_path 	Saving location
	 *  @param string	$session_name	Current session label
	 */
	public function open( $save_path, $session_name ) { 
		$result	= 
		$this->hooks->run( 'session.open', true, [ 
			'save_path'	=> $save_path, 
			'session_name'	=> $session_name
		] );
		if ( !$result ) { return false; }
		
		$state	= $result->data['session_state'] ?? SessionState::None;
		return SessionState::Opened === $state; 
	}
	
	/**
	 *  Run close hook
	 */
	public function close() {
		$result	= $this->hooks->run( 'session.close', true );
		if ( !$result ) { return false; }
		
		$state	= $result->data['session_state'] ?? SessionState::None;
		return SessionState::Closed === $state; 
	}
	
	/**
	 *  Create session ID
	 *  
	 *  @return string
	 */
	public function create_id() { return \bin2hex( \random_bytes( 32 ) ); }
	
	/**
	 *  Validate session ID
	 *  
	 *  @param string	$session_id	Unique identifier
	 *  @return bool
	 */
	public function validate_id( $session_id ) {
		$result	= 
		$this->hooks->run( 'session.id.validate', true, [ 'session_id' => $session_id ] );
		if ( !$result ) { return false; }
		
		return ( bool ) ( $result->data['session_id_valid'] ?? false );
	}
	
	/**
	 *  Read session data by ID
	 *  
	 *  @param string	$session_id	Unique identifier
	 *  @return string
	 */
	public function read( $session_id ) {
		$result	= 
		$this->hooks->run( 'session.read', true, [ 'session_id' => $session_id ] );
		if ( !$result ) { return ''; }
		
		return ( string ) ( $result->data['session_data'] ?? '' );
	}
	
	/**
	 *  Store session data
	 *  
	 *  @param string	$session_id	Unique identifier
	 *  @param string	$data		Session information
	 *  @return bool
	 */
	public function write( $session_id, $data ) {
		$result	= 
		$this->hooks->run( 'session.write', true, [ 
			'session_id' 	=> $session_id, 
			'session_data'	=> $data
		] );
		if ( !$result ) { return false; }
		
		return ( bool ) ( $result->data['session_write'] ?? false );
	}
	
	/**
	 *  Delete session
	 *  
	 *  @param string	$session_id	Unique identifier
	 *  @return bool
	 */
	public function destroy( $session_id ) {
		$result	= 
		$this->hooks->run( 'session.destroy', true, [ 'session_id' => $session_id ] );
		if ( !$result ) { return false; }
		
		$state	= $result->data['session_state'] ?? SessionState::None;
		return SessionState::Destroyed === $state;
	}
	
	/**
	 *  Session garbage collection
	 *  
	 *  @param int		$maxlifetime	Unused maximum TTL
	 *  @return bool
	 */
	public function gc( $maxlifetime ) {
		$result	= 
		$this->hooks->run( 'session.gc', true, [ 'maxlifetime' => $maxlifetime ] );
		if ( !$result ) { return false; }
		
		return ( bool ) ( $result->data['session_gc'] ?? false );
	}
	
	/**
	 *  Update session data with timestamp
	 *  
	 *  @param string	$session_id	Unique identifier
	 *  @return bool
	 */
	public function update_timestamp( $session_id, $data ) {
		$result	= 
		$this->hooks->run( 'session.touch', true, [ 
			'session_id'	=> $session_id, 
			'session_data'	=> $data 
		] );
		if ( !$result ) { return false; }
		
		return ( bool ) ( $result->data['session_touched'] ?? false );
	}
}


/**
 *  @class Form validation
 */
class Forms extends Instance {
	
	private array $keys	= [];
	
	/**
	 *  Form base constructor
	 *  
	 *  @param Config	Configuration settings
	 *  @param Log		Event logger
	 */
	public function __construct( 
		public readonly Config		$config,
		public readonly Logger		$logger,
	) {}

	public static function create( ?Container $container = null ) : static {
		$container	??= Container::instance();
		$logger		= $container->get( Logger::class );
		$config		= $container->get( Config::class );
		
		return new static( $config, $logger );
	}
	
	/**
	 *  Generate unique form ID from name
	 *  
	 *  @param string	$form_name	Form label
	 *  @param bool		$use_id		Use session ID, if true
	 *  @return string
	 */
	public function session_key( string $form_name, bool $use_id = false ) : string {
		if ( isset( $this->keys[$form_name] ) ) { 
			return $this->keys[$form_name]; 
		}
		
		$phrase		= 
		$use_id 
			? $form_name . \session_id()
			: $form_name;
		
		$this->keys[$form_name]	= \hash( 'sha1', $phrase );
		return $this->keys[$form_name];
	}
	
	/**
	 *  Get anti-CSRF token pair from form submission
	 *  
	 *  @param string	$method		Request method
	 *  @return array
	 */
	public function get_token( string $method = 'post' ) : array {
		static $filter	= [
			'nonce'		=> \FILTER_SANITIZE_FULL_SPECIAL_CHARS, 
			'token'		=> \FILTER_SANITIZE_FULL_SPECIAL_CHARS 
		];
		
		// Limit to get or post
		$input	= 'get' === \strtolower( $method ) ? \INPUT_GET : \INPUT_POST;
		return \filter_input_array( $input, $filter, true ) ?? [];
	}
	
	/**
	 *  Generate anti-CSRF token/nonce pair with tokenized options
	 *  
	 *  @param string	$form_name	Form label
	 *  @param string	$method		Request method
	 *  @param array	$options	Optional default options
	 *  @return array
	 */
	public function set_token( 
		string	$form_name,
		string	$method,
		?array	$options	= null
	) : array {
		$default_ttl	 	= 
		$this->config->setting( 'form_ttl', 86400, 'int' );
		
		// Defaults
		$options		??= [
			'allow_upload'	=> false,	// Allow file uploads ( plugins )
			'allow_patch'	=> false,	// Enable PATCH method ( plugins )
			'issued'	=> \time(),	// Form generated
			'once'		=> false,	// Only allow one validation
			'use_id'	=> false,	// Use session id
			
			// Expiration
			'ttl'		=> 
			$this->config->setting( $form_name . '_ttl', $default_ttl, 'int' ),
			
			// Session stored value
			'secret'	=> \bin2hex( \random_bytes( 32 ) )
		];
		
		$options['secret']	??= \bin2hex( \random_bytes( 32 ) );
		
		$use_id	= ( bool ) ( $options['use_id'] ?? false );
		$key	= $this->session_key( $form_name, $use_id );
		$old	= $_SESSION["form_{$key}"] ?? []; // Old form options, if any
		
		// Reset options
		$data	= \array_merge( \is_array( $old ) ? $old : [], $options );
		
		$nonce	= \bin2hex( \random_bytes( 16 ) );	// Public value
		$token	= \hash_hmac( 'sha256', $nonce, $data['secret'] . $method );
		
		$_SESSION["form_{$key}"] = $data;
		
		return [ 
			'time'	=> time(), 
			'token'	=> $token, 
			'nonce'	=> $nonce
		];
	}
	
	/**
	 *  Validate token/nonce pair with form options
	 *  
	 *  @param string	$form_name	Form label
	 *  @param string	$method		Request method
	 *  @param string	$nonce		Sent nonce
	 *  @param string	$token		Sent token
	 *  @param int		$issued		Form issue timestamp
	 *  @param int		$ttl		Time to live
	 *  @param bool		$once		Only validate once if true
	 *  @return string
	 */
	public function token_validate(
		string	$form_name,
		string	$method,
		string	$nonce,
		string	$token,
		?int	$issued	= null,
		?int	$ttl	= null,
		?bool	$once	= null
	) : string {
		$issued		??= time();	// Now
		$ttl		??= 86400;	// 1 Day max
		$once		??= false;	// Allow repeat
		
		$key		= $this->session_key( $form_name );
		$meta		= ( array ) ( $_SESSION["form_{$key}"] ?? [] );
		
		// Find secret key or empty pad
		$missing	= ( empty( $meta ) || !isset( $meta['secret'] ) );
		$secret		= $missing ? \str_repeat( '0', 64 ) : $meta['secret'];
		
		$expected	= \hash_hmac( 'sha256', $nonce, $secret . $method );
		$valid		= \hash_equals( $expected, $token );
		
		// Don't repeat if once is set
		if ( $valid && $once ) {
			unset( $_SESSION["form_{$key}"] );
		}
		
		return match( true ) {
			$missing			=> 'missing', 
			( time() - $issued ) > $ttl	=> 'expired', 
			$valid				=> 'ok', 
			default				=> 'failed'
		};
	}
	
	/**
	 *  Form validation wrapper
	 *  
	 *  @param string	$form_name	Form label
	 *  @param string	$method		Request method
	 *  @param string	$nonce		Sent nonce
	 *  @param string	$token		Sent token
	 *  @return array
	 */
	public function form_validate(
		string	$form_name,
		string	$method,
		string	$nonce,
		string	$token,
		array	$required	= []
	) : array {
		
		$key		= $this->session_key( $form_name );
		$meta		= ( array ) ( $_SESSION["form_{$key}"] ?? [] );
		
		$meta['issued']	??= null;
		$meta['ttl']	??= null;
		$meta['once']	??= null;
		
		$status		= 
		$this->token_validate( 
			form_name	: $form_name, 
			method		: $method, 
			nonce		: $nonce, 
			token		: $token, 
			issued		: $meta['issued'], 
			ttl		: $meta['ttl'], 
			once		: $meta['once']
		);
		
		if ( $status !== 'ok' ) {
			$this->logger->debug( "Form {$form_name} token validation failed" );
			return [
				'valid'		=> false, 
				'status'	=> $status, 
				'message'	=> "Token validation failed: {$status}"
			];
		}
		
		$this->logger->debug( "Form {$form_name} capability check" );
		foreach ( $required as $capability ) {
			if ( empty( $meta[$capability] ) ) {
				$this->logger->debug( "Form {$form_name} capability {$capability} check failed" );
				return [
					'valid'		=> false, 
					'status'	=> 'unauthorized', 
					'message'	=> "Form does not allow: {$capability}"
				];
			}
		}
		
		$this->logger->debug( "Form {$form_name} token validation OK" );
		return [
			'valid'		=> true, 
			'status'	=> 'ok', 
			'message'	=> 'Form is valid', 
			'meta'		=> $meta
		];
	}
}


/**
 *  Main view attribute
 */
#[Attribute( Attribute::TARGET_FUNCTION | Attribute::IS_REPEATABLE )]
class View {
	/**
	 *  View constructor
	 *  
	 *  @param string	$prefix	View domain prefix
	 *  @param string	$path	Include path for view
	 */
	public function __construct(
		public readonly string	$prefix,
		public readonly string	$path
	) {}
}

/**
 *  @class Prefixed view class storage
 */
class ViewRegistry extends Instance {
	/**
	 *  @var array Cached view paths in prefix->directory format
	 */
	private array $paths = [];
	
	public function __construct( private Config $config ) {
		// Start with plugin directory
		$this->paths[''] = $this->config->defaults( 'plugin_dir ');
	}
	
	public static function create( ?Container $container = null ) : static {
		$container	??= Container::instance();
		$config		= $container->get( Config::class );
		return new static( $config );
	}
	
	/**
	 *  Prefixed view cache
	 *  
	 *  @param string	$prefix	View prefix
	 *  @param string	$path	Base view directory for given prefix
	 *  @return array
	 */
	public function add( string $prefix, string $path ) : void {
		$this->paths[$prefix] ??= \rtrim( $path, '/\\' );
	}
	
	public function all() : array { return $this->paths; }
}

/**
 *  @class Identify usable views from registry
 */
class ViewResolver {
	
	public function __construct( private ViewRegistry $registry ) {}
	
	/**
	 *  Validate view path relative to base directory
	 *  
	 *  @param string	$file	Relative view source
	 *  @param string	$base	Base view directory
	 *  @return string
	 */
	private function validate( string $file, string $base ) : string {
		$real_file	= @\realpath( $file );
		$real_base	= @\realpath( $base );
		
		if ( !$real_file || !$real_base ) {
			throw new \RuntimeException( "Error resolving view path" );
		}
		
		if ( !\str_starts_with( $real_file, $real_base ) ) {
			throw new 
			\RuntimeException( "Error with relative view base" );
		}
		
		return $real_file;
	}
	
	/**
	 *  Generate and validate relative view path by name
	 *  
	 *  @param string	$layout	Requested view by file basename
	 *  @return string
	 */
	public function resolve( string $layout ): string {
		$paths = $this->registry->all();

		\uksort( $paths, fn( $a, $b ) => \strlen( $b ) <=> \strlen( $a ) );
		
		foreach ( $paths as $prefix => $dir ) {
			if ( '' !== $prefix && \str_starts_with( $layout, $prefix . ':' ) ) {
				$view = \substr( $layout, \strlen( $prefix ) + 1 );
				return $this->validate( "{$dir}/{$view}.php", $dir );
			}
		}
		
		$default = $paths[''] ?? null;
		if ( $default ) {
			return $this->validate( "{$default}/{$layout}.php", $default );
		}
		
		throw new 
		\RuntimeException( "No view path for: {$layout}" );
	}
}

/**
 *  @class View component output rendering
 */
class ViewRenderer {
	
	public function __construct( private Logger $logger ) {}
	
	/**
	 *  Isolated view source inclusion
	 *  
	 *  @param string	$file	View source file location
	 *  @param array	$vars	Parameter data
	 *  @return string
	 */
	public function render( string $file, array $vars ) : string {
		
		$fn = static function( $file, $vars, Log $logger ) {
			if ( $vars ) { \extract( $vars, \EXTR_SKIP ); }
			
			\ob_start();
			try {
				include $file;
				return \ob_get_clean();
				
			} catch ( \Throwable $e ) {
				\ob_end_flush();
				$logger->error("Error in view {$file}: {$e->getMessage()}");
				
				throw $e; // Throw again
			}
		};
		
		return $fn( $file, $vars, $this->logger );
	}
}

/**
 *  @class Views and layouts for plugins
 */
class ViewService extends Instance {

	private array $cache = [];
	private array $stack = [];

	public function __construct(
		private ViewResolver	$resolver,
		private ViewRenderer	$renderer,
		private Logger		$logger
	) {}
	
	public static function create(
		?ViewResolver	$resolver	= null,
		?ViewRenderer	$renderer	= null,
		?Log		$logger		= null
	) : static {
		$container	= Container::instance();
		$logger		??= $container->get( Logger::class );
		$renderer	??= new ViewRenderer( $logger );
		$resolver	??= new ViewResolver( $container->get( ViewRegistry::class ) );
		
		return new static( $resolver, $renderer, $logger );
	}
	
	// TODO: Templates, hooks etc...
	private function preparse( string $file, array $vars ) {
		return $file;
	}
	
	/**
	 *  Include and render selected view with given variables
	 *  
	 *  @param string	$layout	Rendering layout view
	 *  @param array	$vars	Parsed content to be sent to view for rendering
	 *  @return string
	 */
	public function render( string $layout, array $vars = [] ) : string {
		if ( Util::value_exists_ci( $layout, $this->stack ) ) {
			$this->logger->error( "Recursive view detected: {$layout}" );
			
			throw new 
			\RuntimeException( "Recursive view detected" );
		}
		
		$file = $this->preparse( $file, $vars );
		
		// Mark in stack
		$this->stack[] = $layout;
		try { 
			// Check cache and load
			if ( !isset( $this->cache[$layout] ) ) {
				$file			= 
				$this->resolver->resolve( $layout );
				
				// View must exist and have read permissions 
				if ( !\is_readable( $file ) ) {
					$this->logger->error( "View not found: {$layout}" );
					\array_pop( $this->stack );
					
					throw new 
					\RuntimeException( "View not found" );
				}
				
				$this->cache[$layout] = $file;
			}
			
			// Call on renderer
			return $this->renderer->render( $this->cache[$layout], $vars );
			
		} catch ( \Throwable $e ) {
			$this->logger->error( "Error rendering {$layout}: {$e->getMessage()}" );
		} finally { 
			// Clear from stack 
			\array_pop( $this->stack ); 
		}
	}
}

class ViewLoader extends Instance {
	
	/**
	 *  @var array<string> Ignored classnames
	 */
	private	array	$skipped	= [];
	
	/**
	 *  @var array<string> Already loaded views
	 */
	private array	$classes	= [];

	public function __construct( private ViewRegistry $registry ) {}
	
	public static function create( ?ViewRegistry $registry = null ) {
		$registry ??= Container::instance()->get( ViewRegistry::class );
		
		return new static( $registry );
	}
	
	private function parse( string $class ) : void {
		if ( 
			isset( $this->classes[$class] ) || 
			isset( $this->skipped[$class] )
		) { return; }
		
		if ( !\class_exists( $class ) ) { 
			$this->skipped[$class] = true; 
			return;
		}
		
		$ref			= new \ReflectionClass( $class );
		if ( 
			$ref->isAbstract()		|| 
			$ref->isInternal()		|| 
			!$ref->getAttributes( View::class ) 
		) { 
			$this->skipped[$class] = true;
			return; 
		}
		
		$this->classes[$class]	= true;
		foreach ( $ref->getAttributes( View::class ) as $attr ) {
			$meta	= $attr->newInstance();
			$this->registry->add( $meta->prefix, $meta->path );
		}
	}
	
	public function load() : void {
		// Preload local views
		foreach ( \get_declared_classes() as $class ) {
			$this->parse( $class );
		}
		
		// Skip loading external views in debug mode
		if ( defined( 'DEBUG_MODE' ) ) { return; }
		
		$path		= 
		Text::slash_path( PATH, true ) . 
		\defined( 'VIEW_PATH' ) 
			? Text::slash_path( \constant( 'VIEW_PATH' ), true )
			: 'views/';
		
		$classes 	= Finder::in( $path );
		foreach ( $classes as $info ) {
			$this->parse( $info['class'] );
		}
	}
}


/**
 *  @class Core request error hooks ( can be overriden in plugins )
 */
#[HookContainer]
class ErrorHooks {
	
	public function __construct(
		private readonly HookRegistry $hooks
	) {}
	
	/**
	 *  Templated HTML error wrapper
	 *  
	 *  @example 
	 *  An exception page
	 *  return $this->hooks->run( 'error.render', false, [
	 *  	'code'		=> 500,
	 *  	'title'		=> 'Server Error',
	 *  	'message'	=> $exception->getMessage(),
	 *  ] );
	 */
	#[Hook( name : 'error.render', priority : 1 )]
	public function render( string $event, HookResult $result, array $args ) : HookResult {
		// TODO: Make this language selection dependent
		
		$code		= $args['code']		?? 500;
		$title		= $args['title']	?? 'Server Error';
		$message	= $args['message']	?? 'An unexpected error occurred.';
		
		$uri		= Sanitize::uri( ( string ) ( $args['uri']	?? ( $result->data['uri'] ?? '') ) );
		$back		= Sanitize::uri( ( string ) ( $args['back']	?? '/' ) );
		$search		= Sanitize::uri( ( string ) ( $args['search']	?? '/search' ) );
		
		$template	= Template::create();
		$html		= 
		$template->parse( 'tpl_error', [ 
			'error' => [
				'code'		=> $code,
				'title'		=> $title,
				'message'	=> $message,
				'uri'		=> $uri,
				'back'		=> $back,
				'search'	=> $search
			]
		] );
		
		return $result->add_data( [
			'error_code'	=> $code,
			'error_title'	=> $title,
			'error_html'	=> $html,
			'error_code'	=> $code
		] );
	}
	
	#[Hook( name : 'error.bad_request', priority : 1 )]
	public function bad_request( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 400,
			'error_title'	=> $result->data['title']	?? 'Bad Request',
			'error_message'	=> $result->data['message']	?? 'Invalid request.',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.not_authorized', priority : 1 )]
	public function not_authorized( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 401,
			'error_title'	=> $result->data['title']	?? 'Not Authorized',
			'error_message'	=> $result->data['message']	?? 
				'Insufficient permissions to access resource.',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.forbidden', priority : 1 )]
	public function forbidden( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 403,
			'error_title'	=> $result->data['title']	?? 'Forbidden',
			'error_message'	=> $result->data['message']	?? 'Access to resource is restricted.',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.not_found', priority : 1 )]
	public function not_found( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 404,
			'error_title'	=> $result->data['title']	?? 'Not Found',
			'error_message'	=> $result->data['message']	?? 'Requested resource not found.',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.not_allowed', priority : 1 )]
	public function not_allowed( string $event, HookResult $result, array $args ) : HookResult {
		// TODO: Extract allowed from arguments, including per-uri allowed methods
		return $result->add_data( [
			'error_code'	=> 405,
			'error_title'	=> $result->data['title']	?? 'Not Allowed',
			'error_message'	=> $result->data['message']	?? 'Request method not allowed.',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? [ 'Allow' => 'GET, POST, HEAD, OPTIONS' ]
		] );
	}
	
	#[Hook( name : 'error.bad_uri', priority : 1 )]
	public function bad_uri( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 414,
			'error_title'	=> $result->data['title']	?? 'Invalid URI',
			'error_message'	=> $result->data['message']	?? 'The request path cannot be processed',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.bad_range', priority : 1 )]
	public function bad_range( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 416,
			'error_title'	=> $result->data['title']	?? 'Range Not Satisfiable',
			'error_message'	=> $result->data['message']	?? 'Invalid file range requested',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.form_expired', priority : 1 )]
	public function form_expired( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 419,
			'error_title'	=> $result->data['title']	?? 'Expired',
			'error_message'	=> $result->data['message']	?? 'This form has expired',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.many_requests', priority : 1 )]
	public function request_limit( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 429,
			'error_title'	=> $result->data['title']	?? 'Too many requests',
			'error_message'	=> $result->data['message']	?? 
				'Cannot process this many requests at this time',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
	
	#[Hook( name : 'error.generic', priority : 1 )]
	public function server_error( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'error_code'	=> 500,
			'error_title'	=> $result->data['title']	?? 'Server Error',
			'error_message'	=> $result->data['message']	?? 'An unexpected error occurred.',
			'error_details'	=> $result->data['details']	?? '',
			'error_headers'	=> $result->data['headers']	?? []
		] );
	}
}


/**
 *  @class Page caching for full or partial content
 */
#[SchemaObject( name : 'cache_pages', database : 'cache' )]
#[SchemaIndex( name : 'idx_cache_realm_uri', columns : [ 'realm', 'uri' ], is_unique : true )]
#[SchemaIndex( name : 'idx_cache_created', columns : 'created_at' )]
#[SchemaIndex( name : 'idx_cache_updated', columns : 'updated_at' )]
#[SchemaIndex( name : 'idx_cache_expires', columns : 'expires_at', where : 'expires_at IS NOT NULL' )]
final class CacheTable {
	#[SchemaAutoPrimaryField]
	public int	$cache_id;
	
	#[SchemaField( type : SchemaType::STRING, is_nullable : false )]
	public string	$realm;
	
	#[SchemaField( type : SchemaType::STRING, is_nullable : false )]
	public string	$uri;
	
	#[SchemaField( type : SchemaType::TEXT )]
	public ?string	$content	= null;
	
	#[SchemaField(
		type		: SchemaType::BOOLEAN,
		default_value	: 0,
		check		: 'value IN ( 0, 1 )'
	)]
	public bool	$is_partial	= false;
	
	#[SchemaField(
		type		: SchemaType::INTEGER,
		default_value	: 200,
		check		: 'value BETWEEN 100 AND 599'
	)]
	public int	$status_code	= 200;
	
	#[SchemaJsonField]
	public string	$dynamic_keys	= '{}';
	
	#[SchemaCreatedAtField]
	public string	$created_at;
	
	#[SchemaUpdatedAtField]
	public string	$updated_at;
	
	#[SchemaField( type : SchemaType::DATETIME )]
	public ?string	$expires_at	= null;
}


/**
 *  @class Quick access cache
 */
#[HookContainer]
class CacheAccess {
	/**
	 *  DB SQL
	 */
	public const SQL	= [
		'select'	=>
		"SELECT content, status_code, is_partial, dynamic_keys, expires_at 
			FROM cache_pages WHERE realm = :realm AND uri = :uri LIMIT 1;",
		
		'update'	=>
		"UPDATE cache_summary SET hits = hits + 1, last_access_at = CURRENT_TIMESTAMP
			WHERE realm = :realm AND uri = :uri",
		
		'insert'	=>
		"INSERT INTO cache_pages (
			realm, uri, content, is_partial, status_code, dynamic_keys, expires_at
		) VALUES (
			:realm, :uri, :content, :partial, :status_code, :dynamic_keys, :expires_at
		)
		ON CONFLICT( realm, uri )
		DO UPDATE SET
			content		= excluded.content,
			status_code	= excluded.status_code,
			is_partial	= excluded.is_partial,
			dynamic_keys	= excluded.dynamic_keys,
			expires_at	= excluded.expires_at;"
	];
	
	/**
	 *  @var int Default Time To Live for cached items
	 */
	private int $default_ttl;
	
	/**
	 *  @var string Cache database name
	 */
	private readonly string $db_profile;
	
	public function __construct(
		private readonly Config		$config,
		private readonly Database	$dbh
	) {
		$this->default_ttl	= 
		( int ) $config->setting( 'cache_ttl', 3600, 'int' );
		
		$this->db_profile	= 'cache';
	}
	
	/**
	 *  Update hit statistics for realm and URI
	 *  
	 *  @param string	$realm		Domain, host name, or other sub index
	 *  @param string	$uri		Current cache URI from router or hook
 	 */
	private function update_hit_db( string $realm, string $uri ) : void {
		$this->dbh->result_exec(
			sql	: static::SQL['update'],
			profile	: $this->db_profile,
			params	: [ 'realm' => $realm, 'uri' => $uri ]
		);
	}
	
	/**
	 *  Insert new cache entry
	 *  
	 *  @param array	$params		Prepared statement parameters
	 */
	private function insert_cache_db( array $params ) : void {
		$sql	= static::SQL['insert'];
		
		$this->dbh->result_exec(
			sql	: $sql,
			profile	: $this->db_profile,
			params	: $params
		);
	}
	
	/**
	 *  Build prepared statement parameters based on current state
	 *  
	 *  @param bool		$is_partial	True if this is only for partial content
	 *  @param HookResult	$result		Passed through current hook result
	 *  @param array	$args		Current hook execution arguments
	 *  @return array|null			Viable array for parameters on success or null on failure
	 */
	private function build_params( bool $is_partial, HookResult $result, array $args ) : array|null {
		$page		= $is_partial ? 'partial_content' : 'page_content';
		$content	= $result->data[$page]	?? null;
		
		// Nothing to cache?
		if ( null === $content ) { return null; }
		
		// No key?
		$uri		= $args['uri']		?? null;
		if ( null === $uri ) { return null; }
		
		// Argument options
		$realm		= $args['realm']	?? 'default';
		$ttl		= $args['ttl']		?? $this->default_ttl;
		$exp		= $args['expires_at']	?? null;
		$expires_at	= 
		( $ttl > 0 )
			? \gmdate( 'Y-m-d H:i:s', \time() + $ttl ) 
			: null;
		
		// Payload options
		$status	= $result->data['status_code']	?? 200;
		$keys	= $result->data['dynamic_keys']	?? [];
		return [
			'realm' 	=> $realm,
			'uri'		=> $uri,
			'content'	=> $content,
			'status_code'	=> $status,
			'dynamic_keys'	=> Util::json_uencode( $keys ),
			'expires_at'	=> $expires_at,
			'partial'	=> $is_partial ? 1 : 0
		];
	}
	
	#[Hook( name : 'cache.lookup', priority : 1 )]
	public function lookup( string $event, HookResult $result, array $args ) : HookResult {
		$uri	= $args['uri']		?? null;
		if ( null === $uri ) { return $result; }
		
		$realm	= $args['realm']	?? 'default';
		
		$sql	= static::SQL['select'];
		$row	= 
		$dbh->result_exec( 
			sql	: $sql, 
			profile	: $this->db_profile, 
			params	: [
				'realm' => $realm, 
				'uri'	=> $uri
			], 
			rtype	: 'results' 
		);
		
		// No hit?
		if ( empty( $row ) ) {
			return $result->with_data( [ 'cache_hit' => false ] );
		}
		
		$cache	= $row[0];
		
		// Expiration check
		if ( !empty( $cache['expires_at'] ) ) {
			$exp	= ( int ) $row['expires_at'];
			if ( false !== $exp && $exp <= \time() ) {
				return $result->with_data( [ 'cache_hit' => false ] );
			}
		}
		
		$is_partial	= ( int ) $row['is_partial'] === 1;
		$req_partial	= $args['partial'] ?? false;
		if ( $is_partial && !$req_partial ) {
			return $result->with_data( [ 'cache_hit' => false ] );
		}
		
		$page		= $is_partial ? 'partial_content' : 'page_content';
		$this->update_hit_db( $realm, $uri );
		return $result->with_data( [
			'cache_hit'	=> true,
			$page		=> $cache['content'],
			'status_code'	=> ( int ) $cache['status_code'],
			'dynamic_keys'	=> Util::json_udecode( $row['dynamic_keys'] ) ?? [],
			'is_partial'	=> $is_partial,
			'source'	=> 'cache'
		] );
	}
	
	#[Hook( name : [ 'cache.insert.full', 'cache.insert.partial' ], priority : 1 )]
	public function cache_insert( string $event, HookResult $result, array $args ) : HookResult {
		$is_partial	= 'cache_insert_partial' === $event;
		
		$params		= $this->build_params( $is_partial, $result, $args );
		if ( null === $params ) { return $result; }
		
		$key		= $is_partial ? 'cache_partial_written' : 'cache_full_written';
		$this->insert_cache_db( $params );
		return $result->with_data( [ $key => true ] );
	}
}


/**
 *  @class Syndication feed data builder
 */
#[HookContainer]
class Feeds {
	#[Hook( name : 'feed.collect', priority : 1 )]
	public function collect( string $event, HookResult $result, array $args ) : HookResult {
		$items		= $result->data['feed_items'] ?? [];
		$items[]	= [
			'title'		=> $args['title'],
			'link'		=> $args['link'],
			'content'	=> $args['content'],
			'published'	=> $args['published'],
			'updated'	=> $args['updated']	?? null,
			'author'	=> $args['author']	?? null,
			'categories'	=> $args['categories']	?? [],
			'id'		=> $args['id']		?? null
		];
		
		return $result->with_data( [ 'feed_items' => $items ] );
	}
	
	#[Hook( name : 'feed.meta', priority : 1 )]
	public function meta( string $event, HookResult $result, array $args ) : HookResult {
		return $result->with_data( [
			'feed_meta' => [
				'title'		=> $args['title'],
				'description'	=> $args['description'],
				'link'		=> $args['link'],
				'lang'		=> $args['lang'] ?? 'en-US'
			]
		] );
	}
}


/**
 *  @class Syndication display output helper
 */
#[HookContainer]
class FeedRendering {
	
	#[Hook( name : 'feed.render', priority : 1 )]
	public function render( string $event, HookResult $result, array $args ) : HookResult {
		$meta	= $result->data['feed_meta']	?? [];
		$items	= $result->data['feed_items']	?? [];
		$ftype	= $args['type']			?? 'rss';
		$result	= $result->with_data( [ 'meta'  => $meta, 'items' => $items ] );
		
		return match( $ftype ) {
			'atom'	=> $result->with_template( 'tpl_feed_atom' ),
			'json'	=> $result->with_template( 'tpl_feed_json' ),
			default	=> $result->with_template( 'tpl_feed_rss' )
		};
	}
}


/**
 *  @class Render on-page components
 */
#[HookContainer]
class PageAssets {
	#[Hook( name : 'page.add_feed', priority : 1 )]
	public function add_feed( string $event, HookResult $result, array $args ) : HookResult {
		$feeds		= $result->data['page']['feeds'] ?? [];
		$feeds[]	= [
			'type'	=> $args['type']  ?? 'application/xml',
			'title'	=> $args['title'] ?? '',
			'href'	=> $args['href']  ?? ''
		];
		
		return $result->with_data( [
			'page'	=> 
			\array_merge( $result->data['page'] ?? [], [
				'feeds'	=> $feeds
			] )
		]);
	}
	
	/**
	 *  Add link tag details
	 *  
	 *  @example 
	 *  Stylesheet:
	 *  $this->registry->run( 'page.add_head_link', false, [
	 *  	'rel'	=> 'stylesheet',
	 *  	'href'	=> '/theme/style.css'
	 *  ] );
	 *  
	 *  Translation:
	 *  $this->registry->run( 'page.add_head_link', false, [
	 *  	'rel'		=> 'alternate',
	 *  	'hreflang'	=> 'fr',
	 *  	'href'		=> '/fr/'
	 *  ] );
	 *  
	 *  RSS feed:
	 *  $this->registry->run( 'page.add_head_link', false, [
	 *  	'rel	=> 'alternate',
	 *  	'type'	=> 'application/rss+xml',
	 *  	'title'	=> 'RSS Feed',
	 *  	'href'	=> '/feed/rss'
	 *  ] );
	 */
	#[Hook( name : [ 'page.add_head_link', 'page.add_body_link' ], priority : 1 )]
	public function add_link( string $event, HookResult $result, array $args ) : HookResult {
		$key = ( $event === 'page.add_head_link')
			? 'head_links'
			: 'body_links';
			
		$links		= $result->data['page'][$key] ?? [];
		$links[]	= $args;
		return $result->with_data( [
			'page'	=> 
			\array_merge( $result->data['page'] ?? [], [ $key => $links ] )
		]);
	}
	
	/**
	 *  Add meta tags to page
	 *  
	 *  @example
	 *  Charset:
	 *  $this->registry->run( 'page.add_meta', true [ 'charset' => 'UTF-8' ] );
	 *  
	 *  Canonical:
	 *  $this->registry->run( 'page.add_meta', [
	 *  	'name'		=> 'canonical',
	 *  	'content'	=> $post['canonical_url']
	 *  ] );
	 *  
	 *  OpenGraph:
	 *  $this->registry->run( 'page.add_meta', true, [ 
	 *  	'property'	=> 'og:title',
	 *  	'content'	=> $post['title']
	 *  ] );
	 *  
	 *  Custom details:
	 *  $this->registry->( 'page.add_meta', true, [
	 *  	'name'		=> 'theme',
	.*  	'content'	=> 'dark',
	 *  	'data'		=> [
	 *  		'generated'	=> 'true',
	 *  		'page-type'	=> 'post'
	 *  	]
	 *  ] );
	 */
	#[Hook( name : 'page.add_meta', priority : 1 )]
	public function add_meta( string $event, HookResult $result, array $args ) : HookResult {
		$meta	= $result->data['page']['meta_tags'] ?? [];
		$meta[]	= $args;
		
		return $result->with_data( [
			'page'	=> 
			\array_merge( $result->data['page'] ?? [], [
				'meta_tags' => $meta
			] )
		] );
	}
	
	/**
	 *  Add javascript tag details to page
	 *  
	 *  @example 
	 *  $registry->run( 'page.add_head_js', false, [
	 *  	'src'			=> '/theme/js/app.js',
	 *  	'async'			=> true,
	 *  	'defer'			=> false,
	 *  	'module'		=> false,
	 *  	'crossorigin'		=> 'anonymous',
	 *  	'integrity'		=> 'sha384-...',
	 *  	'referrerpolicy'	=> 'no-referrer',
	 *  	'data'			=> [
	 *  		'page-type'	=> 'post',
	 *  		'wysiwyg'	=> 'enabled'
	 *  	]
	 *  ] );
	 */
	#[Hook( name : [ 'page.add_head_js', 'page.add_body_js' ], priority : 1 )]
	public function add_js( string $event, HookResult $result, array $args ) : HookResult {
		$key		= 
		( 'page.add_head_js' === $event ) 
			? 'head_js'
			: 'body_js';
		
		$js	= $result->data['page'][$key] ?? [];
		$js[]	= $args;
		return $result->with_data( [
			'page'	=> \array_merge( $result->data['page'] ?? [], [ $key => $js ] )
		] );
	}
	
	#[Hook( name : 'page.add_body_class', priority : 1 )]
	public function add_body_class( string $event, HookResult $result, array $args ) : HookResult {
		$classes	= $result->data['page']['body_classes'] ?? '';
		$classes	.= ' ' . $args['class'];
		
		return $result->with_data( [
			'page'	=> 
			\array_merge( $result->data['page'] ?? [], [
				'body_classes' => \trim( $classes )
			] )
		] );
	}
	
	#[Hook( name : 'page.add_extra', priority : 1 )]
	public function add_extra( string $event, HookResult $result, array $args ) : HookResult {
		$extra		= $result->data['page']['extra'] ?? '';
		$extra		.= ' ' . $args['attr'];
		
		return $result->with_data( [
			'page'	=> 
			\array_merge( $result->data['page'] ?? [], [ 'extra' => \trim( $extra ) ] )
		] );
	}
	
	#[Hook( name : 'page.body_before', priority : 1 )]
	public function body_before( string $event, HookResult $result, array $args ) : HookResult {
		return $result->with_data( [
			'page'	=> 
			\array_merge( $result->data['page'] ?? [], [
				'body_before' => $args['html']
			] )
		] );
	}
	
	#[Hook( name : 'page.body_after', priority : 1 )]
	public function body_after( string $event, HookResult $result, array $args ) : HookResult {
		return $result->with_data( [
			'page'	=> 
			\array_merge( $result->data['page'] ?? [], [
				'body_after' => $args['html']
			] )
		] );
	}
}


/**
 *  @class HTML page builder
 */
#[HookContainer]
class PageRendering {
	
	public function __construct( private readonly Config $config ) {}
	
	/**
	 *  @example
	 *  $result = $this->hooks->run('page.render', false, $result->data );
	 */
	#[Hook( name : 'page.render', priority : 100 )]
	public function render( string $event, HookResult $result, array $args ) : HookResult {
		$title		= $result->data['title']	?? $args['title']	?? 
					$result->data['post']['title']	?? '';
		
		$lang		= $result->data['lang']		?? $args['lang']	?? 
					$this->config->setting( 'lang', 'en-US' );
		
		$body_classes	= $result->data['body_classes']	?? 
					$args['body_classes'] ?? '';
		
		$body		= $result->data['body']		?? $args['body']	?? '';
		$head_js	= $result->data['head_js']	?? $args['head_js']	?? [];
		$body_js	= $result->data['body_js']	?? $args['body_js']	?? [];
		$meta_tags	= $result->data['meta_tags']	?? $args['meta_tags']	?? [];
		$head_links	= $result->data['head_links']	?? $args['head_links']	?? [];
		$feeds		= $result->data['feeds']	?? $args['feeds']	?? [];
		$extra		= $result->data['extra']	?? $args['extra']	?? '';
		
		return $result
			->with_data( [
				'page' => [
					'title'		=> $title,
					'lang'		=> $lang,
					'body_classes'	=> $body_classes,
					'meta_tags'	=> $meta_tags,
					'head_links'	=> $head_links,
					'feeds'		=> $feeds,
					'head_js'	=> $head_js,
					'body_js'	=> $body_js,
					'extra'		=> $extra,
					'body'		=> $body
				]
			] )
			->with_template( 'tpl_page' );
	}
}


/**
 *  @class On-page special sections
 */
#[HookContainer]
class PageComponents{
	/**
	 *  @example
	 *  $result = $this->hooks->run( 'page.heading', true, [
	 *  	'title'		=> $page_title,
	 *  	'tagline'	=> $site_tagline,
	 *  	'home'		=> '/',
	 *  ] );
	 *  
	 *  Or in-template:
	 *  {hook:page.heading}
	 */
	#[Hook( name : 'page.heading', priority : 1 )]
	public function heading( string $event, HookResult $result, array $args ) : HookResult {
		$heading	= $result->data['heading'] ?? ( $args['heading'] ?? [] );
		$classes 	= $heading['classes'] ?? ( $args['classes'] ?? [] );
		
		$heading	= 
		\array_merge( $heading, [
			'title'		=> $args['title']	?? 'Untitled',
			'tagline'	=> $args['tagline']	?? '',
			'home'		=> $args['home']	?? '/',
			
			'classes'	=> 
			Template::extract_classes(
				$classes,
				[
					'heading',
					'wrap',
					'title',
					'title_link',
					'tagline',
					'search_wrap'
				]
			)
		] );
		return $result
			->with_data( [ 'heading' => $heading ] )
			->with_template( 'tpl_page_heading' );
	}
	
	#[Hook( name : 'page.footer', priority : 1 )]
	public function footer( string $event, HookResult $result, array $args ) : HookResult {
		$footer		= $result->data['footer'] ?? ( $args['footer'] ?? [] );
		$classes	= $footer['classes'] ?? ( $args['classes'] ?? [] );
		
		$footer		= 
		\array_merge( $footer, [
			'classes'	=> 
			Template::extract_classes( $classes, [ 'block', 'wrap' ] )
	 	] );
		return $result
			->with_data( [ 'footer' => $footer ] )
			->with_template( 'tpl_page_footer' );
	}
	
	/**
	 *  @example
	 *  $result = $this->hooks->run( 'page.search_form', false, [
	 *  	'action' => '/search'
	 *  ] );
	 *  
	 *  Or in-template:
	 *  {hook:page.search_form}
	 */
	#[Hook( name : 'page.search_form', priority : 1 )]
	public function search_form( string $event, HookResult $result, array $args ) : HookResult {
		$search		= $result->data['search_form'] ?? ( $args['search_form'] ?? [] );
		$classes	= $search['classes'] ?? ( $args['classes'] ?? [] );
		
		$search		=
		\array_merge( $search, [
			'action'	=> $args['action'] ?? ( $search['action'] ?? '/' ),
			'method'	=> $args['method'] ?? ( $search['method'] ?? 'get' ),
			'classes'	=> 
			Template::extract_classes( $classes, [
				'form',
				'fieldset',
				'input',
				'button',
			] )
		] );
		
		return $result
			->with_data( [ 'search' => $search ] )
			->with_template( 'tpl_search_form' );
	}
}


/**
 *  @class User input forms, field processing and rendering
 */
#[HookContainer] 
class FormComponents {
	
	private function __construct(
		private readonly Config		$config,
		private readonly Forms		$forms,
		private readonly HookRegistry	$registry
	) {}
	
	private function default_tpl( HookResult $result, array $args, string $tpl ) : string {
		return $result->data[$tpl] ?? ( $args[$tpl] ?? $tpl );
	}
	
	/**
	 *  Generate anti-XSRF token, nonce, and other initialization data
	 */
	#[Hook( name : 'form.init', priority : 1 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$form_name	= $args['name']		?? 'generic';
		$method		= $args['method']	?? 'post';
		
		$token		= $this->forms->set_token( $form_name, $method );
		return $result->add_data( [
			'form' => [
				'name'  => $form_name,
				'method'=> $method,
				'nonce' => $token['nonce'],
				'token' => $token['token'],
				'meta'  => ''  // TODO
			]
		] );
	}
	
	/**
	 *  Inject anti-Cross-Site-Request Forgery token and metadata 
	 */
	#[Hook( name : 'form.xsrf', priority : 1 )]
	public function xsrf( string $event, HookResult $result, array $args ) : HookResult {
		$form	= $result->data['form'] ?? ( $args['form'] ?? [] );
		
		// If no XSRF fields exist, output nothing
		if (
			empty( $form['nonce'] )	&&
			empty( $form['token'] )	&&
			empty( $form['meta'] )
		) { return $result; }
		
		return $result->with_template( 'tpl_input_xsrf' );
	}
	
	/**
	 *  Form input generator. Uses 'form.field.type' format where type = the input
	 *  
	 *  @example 
	 *  A text input hook
	 *  #[Hook(name : 'form.field.text', priority : 1)]
	 *  public function field_text(string $event, HookResult $result, array $args): HookResult {
	 *  	return $result->with_template('tpl_field_text');
	 *  }
	 *  
	 *  Possible HTML template for a text input
	 *  <div class="{{forms.classes.field}} {{forms.classes.text_field}}">
	 *  	<label for="{{field.id}}" class="{{forms.classes.text_label}}">{{field.label}}</label>
	 *  	<input type="text" id="{{field.id}}" name="{{field.name}}" class={{fields.classes.text}}
	 *  		value="{{field.value}}" class="{{field.classes.input}}">
	 *  </div>
	 *  
	 *  Possible HTML template for a select input
	 *  <div class="{{forms.classes.field}} {{forms_classes.select_field}}">
	 *  	<label for="{{field.id}}" class="{{forms.classes.select_label}}>{{field.label}}</label>
	 *  		<select id="{{field.id}}" name="{{field.name}}" class="{{fields.classes.select}}">
	 *  		{foreach:field.options}
	 *  		<option value="{{option.value}}" {if:option.selected}selected{endif}>{{option.label}}</option>
	 *  		{endforeach}
	 *  		</select>
	 *  </div>
	 */
	#[Hook( name : 'form.field_items', priority : 1 )]
	public function field_items( string $event, HookResult $result, array $args ) : HookResult {
		$form	= $result->data['form'] ?? [];
		$fields	= $form['fields'] ?? [];
		if ( empty( $form ) || empty( $fields ) ) { return $result; }
		
		$html = '';
		foreach ( $fields as $field ) {
			// Field-specific hook ( defaults to text )
			$ftype	= $field['type'] ?? 'text';
			$html	.= 
			$this->registry->run( 
				name		: "form.field.{$ftype}", 
				is_cached 	: false, 
				args		: [ 'field' => $field ] 
			)->get_html();
		}
		return $result->append_html( $html );
	}
	
	/**
	 *  Render form input fields from template(s)
	 *  
	 *  @example
	 *  {hook:form.before}
	 *  	<form action="{{form.action}}" method="{{form.method}}">
	 *  		{hook:form.xsrf}
	 *  		{hook:form.fields}
	 *  		{hook:form.errors}
	 *  		<button type="submit">{{form.submit_label}}</button>
	 *  	</form>
	 *  {hook:form.after}
	 */
	#[Hook( name : 'form.fields', priority : 1 )]
	public function fields( string $event, HookResult $result, array $args ) : HookResult {
		return $result->with_template( 
			$this->default_tpl( $result, $args, 'tpl_form_fields' ) 
		);
	}
	
	/**
	 *  Render validation error info
	 */
	#[Hook( name : 'form.errors', priority : 1 )]
	public function errors( string $event, HookResult $result, array $args ) : HookResult {
		$errors = $result->data['form']['errors'] ?? [];
		if ( !$errors ) { return $result; }
		
		return $result->with_template( 
			$this->default_tpl( $result, $args, 'tpl_form_errors' ) 
		);
	}
	
	/**
	 *  Render succcess message(s), if any
	 */
	#[Hook( name : 'form.success', priority : 1 )]
	public function success( string $event, HookResult $result, array $args ) : HookResult {
		if ( !( $result->data['form']['success'] ?? false ) ) { 
			return $result; 
		}
		
		return $result->with_template( 
			$this->default_tpl( $result, $args, 'tpl_form_success' )
	 	);
	}
	
	/**
	 *  Validate anti-XSRF measures and pass along additional form data
	 */
	#[Hook( name : 'form.validate', priority : 1 )]
	public function validate( string $event, HookResult $result, array $args ) : HookResult { 
		$form	= $result->data['form']	?? [];
		$method	= $form['method'] 	?? 'get';
		
		$input	= $this->forms->get_token( $method );
		$status	= $this->forms->form_validate(
			$form['name'],
			$method,
			$input['nonce']		?? '',
			$input['token']		?? '',
			$form['required']	?? []
		);
		
		return $result->add_data( [ 'form' => \array_merge( $form, $status ) ]);
	}
	
	/**
	 *  Run custom form handler(s)
	 */
	#[Hook( name : 'form.process', priority : 1 )]
	public function process( string $event, HookResult $result, array $args ) : HookResult {
		$form = $result->data['form'] ?? [];
		
		if ( !( $form['valid'] ?? false ) ) { return $result; }
		
		$handler = $args['handler'] ?? null; // Callback
		if ( $handler && \is_callable( $handler ) ) {
			$output = $handler( $form, $args );
			return $result->add_data( [ 'form' => \array_merge( $form, $output ) ] );
		}
		
		return $result;
	}
	
	/**
	 *  Render final form output
	 */
	#[Hook( name : 'form.render', priority : 1 )]
	public function render( string $event, HookResult $result, array $args ) : HookResult { 
		return $result->with_template( 
			$this->default_tpl( $result, $args, 'tpl_form' ) 
		);
	}
}


/**
 *  @class Configuration-based site location navigation
 */
#[HookContainer]
class PageNavigation {
	
	private array $nav_config;
	
	public function __construct(
		private readonly Config		$config,
		private readonly Template	$template
	) {
		$this->nav_config = [
			'main_links'	=> $this->config->setting( 'main_links' ),
			'about_links'	=> $this->config->setting( 'about_links' ),
			'footer_links'	=> $this->config->setting( 'footer_links' ),
		];
	}
	
	/**
	 *  Send link data through template
	 *  
	 *  @param array	$links	Raw link list from config
	 *  @param array	$vars	Placeholder replacements
	 *  @return array
	 */
	private function build_items( array $links, array $vars ) : array {
		$items = [];
		foreach ( $links as $link ) {
			// Parse raw strings as templates
			$href	= $this->template->parse( $link['url'], $vars );
			$label	= $this->template->parse( $link['text'], $vars );
			
			$items[] = [
				'label'		=> $label,
				'href'		=> $href,
				'active'	=> false,
				'classes'	=> 'nav-item'
			];
		}
		return $items;
	}
	
	#[Hook( name : [ 'nav.main', 'nav.about', 'nav.footer' ], priority : 1 )]
	public function render( string $event, HookResult $result, array $args ) : HookResult {
		// TODO: Make these route and config based relative paths
		$vars = [
			'home'		=> $args['home']	?? '/',
			'feedlink'	=> $args['feedlink']	?? '/feed',
		];
		
		$param	= 
		match( $event ) {
			'nav.about'	=> [ 'about_links', 'nav_about' ],
			'nav.footer'	=> [ 'footer_links', 'nav_footer' ],
			default		=> [ 'main_links', 'nav_main' ]
		};
		
		$items = $this->build_items( $this->nav_config[$param[0] ], $vars);
		return $result->with_data( [
			"{$param[1]}" => [
				'items'		=> $items,
				'classes'	=> "nav {$param[1]}"
			]
		] );
	}
	
	#[Hook( name : [ 'nav.index.pagination', 'nav.archive.pagination' ], priority : 1 )]
	public function pagination( string $event, HookResult $result, array $args ) : HookResult {
		$year		= $args['year']			?? null;
		$month		= $args['month']		?? null;
		$day		= $args['day']			?? null;
		$page		= ( int ) ( $args['page'] ?? 1 );
		$total		= ( int ) ( $args['total'] ?? 1 );
		
		$base		= $result->data['nav_root']	?? '';
		$has_more	= $result->data['archive_has_more'] ?? false;
		
		if ( 'nav.archive.pagination' === $event ) {
			$base	.= "/$year";
			if ( $month ) { $base .= "/$month"; }
			if ( $day ) { $base .= "/$day"; }
		}
		
		return $result
			->with_data( [
				'base_url'	=> $base,
				'prev_page'	=> $page > 1 ? $page - 1 : null,
				'next_page'	=> $has_more ? $page + 1 : null
			] )
			->with_template( 'tpl_pagination' );
	}
}


/**
 *  @class Post, page index, and archive rendering helpers
 */
#[HookContainer]
class PostRender {
	
	public const CSS_CLASSES	= [
		'block', 'wrap', 'heading', 'heading_wrap', 'title',
		'title_link', 'pub', 'readtime', 'body_wrap', 'nextprev'
	];
	
	public function __construct(
		private readonly Config		$config,
		private readonly Language	$lang,
		private readonly HookRegistry	$hooks
	) {}
	
	#[Hook( name : 'post.format', priority : 1 )]
	public function render( string $event, HookResult $result, array $args ) : HookResult {
		$post = $result->data['post'] ?? null;
		if ( !$post ) { return $result; }
		
		$tags			= 
		$this->hooks->run( 'tag.parse', false, [
			'tag_slugs'	=> $result->data['tag_slugs'] ?? '',
			'tag_terms'	=> $result->data['tag_terms'] ?? ''
		] )->data['tags'] ?? [];
		
		$post['permalink'] 	??= $post['path'];
		
		// TODO: Timezone offset
		$fmt			= $this->config->setting( 'date_format', 'F j, Y' );
		$post['date_utc']	= date( 'c', \strtotime( $post['published'] ) );
		$post['date_stamp']	= date( $fmt, \strtotime( $post['published'] ) );
		
		$read			= ( int ) ( $args['read_time'] ?? 1 );
		
		$phrase			= $this->lang->term( 'headings:readtime', '{time} minutes' );
		$post['read_time']	= \strtr( $prhase, [ '{time}' => $read ] );
		
		// Merge CSS classes
		$post['classes']	??= $result->data['post']['classes'] ?? ( $args['classes'] ?? [] );
		
		return $result
			->with_data( [
				'post_rendered'	=> true,
				'post'		=> $post, // TODO: HTML formatting
				'tags'		=> $tags,
				'classes'	=> Template::extract_classes( $classes, static::CSS_CLASSES )
			] );
	}
	
	#[Hook( name : 'post.render_index', priority : 1 )]
	public function render_index( string $event, HookResult $result, array $args ) : HookResult {
		$posts	= 
		$result->data['posts_recent']		?? 
			$result->data['posts_by_tag']	?? 
			$result->data['archive_posts']	?? 
			( $args['posts'] ?? [] );
		
		if ( !$posts ) { return $result; }
		
		return $result
			->with_data( [
				'posts' => $posts
			] )
			->with_template( 'tpl_post_index' );
	}
}


/**
 *  @class Content searching hooks
 */
#[HookContainer]
class PostSearch {
	
	/**
	 *  Content database profile
	 */
	private readonly string $db_profile;
	
	public const CSS_CLASSES	= [
		'wrap', 'h', 'nav', 'ul', 'item', 'link', 'title', 'pub'
	];
	
	public const SQL		= [
	'insert_search'		=>
		"INSERT INTO post_search ( post_id, title, body, tags )
		VALUES ( :id, :title, :body, :tags )",
	
	'update_search'		=>
		"UPDATE post_search
			SET title = :title, body  = :body, tags  = :tags
			WHERE post_id = :id",
	
	'content_search'	=> 
		'SELECT p.id AS id, p.post_content AS post_content, 
			GROUP_CONCAT( t.term ) AS terms 
			FROM posts p
			LEFT JOIN post_tags pt ON p.id = pt.post_id
			LEFT JOIN tags t ON pt.tag_slug = t.slug
			WHERE p.id = :id
			GROUP BY p.id;',
	
	'update_search_tags'	=> 
		"UPDATE post_search SET tags = :tags WHERE post_id = :id",
	
	'delete_search'		=> 
		"DELETE FROM post_search WHERE post_id = :id",
	
	'select_related'	=>
		"SELECT p.*, ps.title as title, bm25( ps ) AS rank
			FROM post_search ps
			JOIN posts p ON ps.rowid = p.id
			WHERE post_search MATCH :query
				AND p.id != :id
				ORDER BY rank
				LIMIT :limit"
	];
	
	/**
	 *  Search constructor
	 *  
	 *  @param Config		$config		Configuration settings
	 *  @param Database		$dbh		Content storage
	 *  @param Language		$lang		Translation and localization
	 */
	public function __construct(
		private readonly Config		$config,
		private readonly Database	$dbh,
		private readonly Language	$lang
	) {
		$this->db_profile	= 'bare';
	}
	
	#[Hook( name : 'search.insert_post', priority : 1 )]
	public function insert( string $event, HookResult $result, array $args ) : HookResult {
		$post = $result->data['post'] ?? null;
		if ( !$post ) { return $result; }
		
		$tags = $result->data['tags'] ?? [];
		$this->dbh->result_exec(
			sql	: static::SQL['insert_search'],
			profile	: $this->db_profile,
			params : [
				'id'	=> $post['id'],
				'title' => $post['title'],
				'body'	=> $post['post_content'],
				'tags'	=> \implode( ',', \array_column( $tags, 'slug' ) )
			]
		);
		
		return $result->with_data( [ 'search_inserted' => true ] );
	}
	
	#[Hook( name : 'search.update_post', priority : 1 )]
	public function update( string $event, HookResult $result, array $args ) : HookResult {
		$post = $result->data['post'] ?? null;
		if ( !$post ) {	return $result;	}
		
		$tags = $result->data['tags'] ?? [];
		
		$this->dbh->result_exec(
			sql	: static::SQL['update_search'],
			profile	: $this->db_profile,
			params 	: [
				'id'	=> $post['id'],
				'title'	=> $post['title'],
				'body'	=> $post['post_content'],
				'tags'	=> \implode( ',', \array_column( $tags, 'slug ' ) )
			]
		);
		
		return $result->with_data( [ 'search_updated' => true ] );
	}
	
	#[Hook( name : 'search.update_tags', priority : 1 )]
	public function update_tags( string $event, HookResult $result, array $args ) : HookResult {
		$post = $result->data['post'] ?? null;
		if ( !$post ) {	return $result;	}
		
		$tags = $result->data['tags'] ?? [];
		
		$this->dbh->result_exec(
			sql	: static::SQL['update_search_tags'],
			profile	: $this->db_profile,
			params	: [
				'id'	=> $post['id'],
				'tags'	=> \implode( ',', \array_column( $tags, 'slug' ) )
			]
		);
		
		return $result->with_data( [ 'search_tags_updated' => true ] );
	}
	
	#[Hook( name : 'search.delete_post', priority : 1 )]
	public function delete( string $event, HookResult $result, array $args ) : HookResult {
		$post = $result->data['post'] ?? null;
		if ( !$post ) {	return $result;	}
		
		// Remove from FTS
		$this->dbh->result_exec(
			sql	: static::SQL['delete_search'],
			profile	: $this->db_profile,
			params	: [ 'id' => $post['id'] ]
		);
		return $result->with_data( [ 'search_deleted' => true ] );
	}
	
	#[Hook( name : 'search.related_posts', priority : 1 ) ]
	public function related( string $event, HookResult $result, array $args ) : HookResult {
		$post_id	= $args['params']['post_id'] ?? null;
		if ( !$post_id ) { return $result; }
		
		$rows	= $this->dbh->result_exec(
			sql	: static::SQL['content_search'],
			profile	: $this->db_profile,
			params	: [ 'id' => $post_id ],
			rtype	: 'results'
		);
		
		if ( !$rows ) { return $result; }
		$post	= $rows[0];
		
		$query	= 
		$this->lang->filter_common_words( 
			( $post['terms'] ?? '' ) . 
			$post['post_content'], false 
		);
		
		$rel	= $this->config->setting( 'related_limit', 5, 'int' );
		$rows	= 
		$this->dbh->result_exec(
			sql	: static::SQL['select_related'],
			profile	: $this->db_profile,
			params	: [
				'query' => $query,
				'id'	=> $post['id'],
				'limit'	=> $rel
			],
			rtype	: 'results'
		);
		
		if ( !$rows ) { return $result; }
		$classes		= 
		$post['classes']['related']				?? 
			$result->data['post']['classes']['related']	?? 
			( $args['classes']['related'] ?? [] );
		
		$context = [
			'posts'	=> $rows,
			'post'	=> [
				'classes'	=> [
					'related' => 
					Template::extract_classes( $classes, static::CSS_CLASSES )
				]
			]
		];
		
		return $result->with_html(
			$this->registry->render( 'tpl_related_posts', $context )
		);
	}
}


/**
 *  @class Tagging and sorting events
 */
#[HookContainer]
class PostTagAccess {
	
	private readonly string $db_profile;
	
	public const SQL = [
	'insert_tag'		=> 
		"INSERT INTO tags ( slug, term )
		VALUES ( :slug, :term ) 
		ON CONFLICT( slug ) DO NOTHING",
	
	'insert_post_tag'	=>
		"INSERT INTO post_tags ( post_id, tag_slug )
		VALUES ( :post_id, :slug )
		ON CONFLICT( post_id, tag_slug ) DO NOTHING",
	
	'delete_by_tag'	=>
		"DELETE FROM post_tags WHERE post_id = :post_id AND tag_slug = :slug",
		
	'delete_by_post'	=>
		"DELETE FROM post_tags WHERE post_id = :post_id",
	
	'select_by_tag'		=>
		"SELECT p.*,
		GROUP_CONCAT( t.slug ) AS tag_slugs,
		GROUP_CONCAT( t.term ) AS tag_terms
		
		FROM posts p
		JOIN post_tags pt ON p.id = pt.post_id
		JOIN tags t ON pt.tag_slug = t.slug
		WHERE pt.tag_slug = :slug
			GROUP BY p.id
			ORDER BY p.published DESC"
	];
	
	/**
	 *  Tag constructor
	 *  
	 *  @param Config		$config		Configuration settings
	 *  @param Database		$dbh		Content storage
	 */
	public function __construct(
		private readonly Config		$config,
		private readonly Database	$dbh
	) {
		$this->db_profile	= 'bare';
	}
	
	private function apply_post_tags( int $post_id, array $tags ) {
		foreach ( $tags as $tag ) {
			$slug = Util::slug( $tag );
			
			// Insert tag if missing
			$this->dbh->result_exec(
				sql	: static::SQL['insert_tag'],
				profile	: $this->db_profile,
				params	: [
					'slug'		=> $slug,
					'term'		=> $tag
				]
			);
			
			// Apply tag to post
			$this->dbh->result_exec(
				sql	: static::SQL['insert_post_tag'],
				profile : $this->db_profile,
				params	: [
					'post_id'	=> $post_id,
					'slug'		=> $slug
				]
			);
		}
	}
	
	private function process( string $slugs, string $terms ) : array {
		$slug_list = \explode( ',', $slugs );
		$term_list = \explode( ',', $terms );
		
		$tags = [];
		foreach ( $slug_list as $i => $slug ) {
			if ( '' === $slug ) { continue; }
			$tags[] = [
				'slug' => $slug,
				'term' => $term_list[$i] ?? $slug
			];
		}
		return $tags;
	}
	
	#[Hook( name : 'tag.parse', priority : 1 )]
	public function parse( string $event, HookResult $result, array $args ) : HookResult {
		$slugs = \trim( $args['tag_slugs'] ?? $result->data['tag_slugs'] ?? '' );
		$terms = \trim( $args['tag_terms'] ?? $result->data['tag_terms'] ?? '' );
		
		if ( !$slugs || !$terms ) { return $result->with_data( [ 'tags' => [] ] ); }
		
		$tags	= $this->process( $slugs, $terms );
		return $result->with_data( [ 'tags' => $tags ] );
	}
	
	#[Hook( name : 'tag.parse_archive', priority : 1 )]
	public function parse_archive( string $event, HookResult $result, array $args ) : HookResult {
		$posts	= $result->data['archive_posts'] ?? ( $args['posts'] ?? [] );
		if ( !$posts ) { return $result; }
		
		foreach ( $posts as &$post ) {
			$slugs = \trim( $post['tag_slugs'] ?? '' );
			$terms = \trim( $post['tag_terms'] ?? '' );
			
			if ( '' === $slugs ) {
				$post['tags'] = [];
				continue;
			}
			$post['tags'] = $this->process( $slugs, $terms );
		}
		
		return $result->with_data( [ 'posts' => $posts ] );
	}
	
	#[Hook( name : [ 'tag.apply', 'tags.apply' ], priority : 1 )]
	public function apply( string $event, HookResult $result, array $args ) : HookResult {
		$post_id	= $args['params']['post_id'] ?? $result->data['post']['id'] ?? null;
		$tags		= $args['params']['tags'] ?? $result->data['tags'] ?? [];
		
		if ( !$post_id || empty( $tags ) ) { return $result; }
		
		$this->apply_post_tags( ( int ) $post_id, ( array ) $tags);
		
		return $result;
	}
	
	#[Hook( name : 'tag.remove', priority : 1 )]
	public function remove( string $event, HookResult $result, array $args ) : HookResult {
		$post_id	= $args['params']['post_id'] ?? null;
		$slug		= $args['params']['slug'] ?? null;
		
		if ( !$post_id || !$slug ) { return $result; }
		
		$this->dbh->result_exec(
			sql	: static::SQL['delete_by_post'],
			profile	: $this->db_profile,
			params	: [
				'post_id'	=> $post_id,
				'slug'		=> $slug
			]
		);
		
		return $result->with_data( [ 'tag_removed' => true ] );
	}
	
	#[Hook( name : 'tag.replace', priority : 1 )]
	public function replace( string $event, HookResult $result, array $args ) : HookResult {
		$post_id	= $result->data['post']['id'] ?? null;
		$new_tags	= $args['params']['tags'] ?? null;

		if ( !$post_id || !$new_tags ) { return $result; }
		
		// Remove all existing tags
		$this->dbh->result_exec(
			sql	: static::SQL['delete_by_tag'],
			profile	: $this->db_profile,
			params	: [ 'post_id' => $post_id ]
		);
		
		// Apply new tags
		$this->apply_post_tags( $post_id, $new_tags );
		return $result->with_data( [ 'tags_replaced' => true ] );
	}
}


/**
 *  @class Content entry handling
 */
#[HookContainer]
class PostAccess {
	
	/**
	 *  Content database profile
	 */
	private readonly string $db_profile;
	
	public const SQL = [
	'select'		=>
		"SELECT p.*,
			GROUP_CONCAT(t.slug) AS tag_slugs,
			GROUP_CONCAT(t.term) AS tag_terms
			
		FROM posts p
		LEFT JOIN post_tags pt ON p.id = pt.post_id
		LEFT JOIN tags t ON pt.tag_slug = t.slug
		WHERE p.published IS NOT NULL
			GROUP BY p.id
			ORDER BY p.published DESC
			LIMIT :limit OFFSET :offset;",
	
	'select_by_path'	=>
		"SELECT p.*, 
		GROUP_CONCAT( t.slug ) AS tag_slugs,
		GROUP_CONCAT( t.term ) AS tag_terms
		
		FROM posts p 
		LEFT JOIN post_tags pt ON p.id = pt.post_id
		LEFT JOIN tags t ON pt.tag_slug = t.slug
		WHERE p.post_path = :path GROUP BY p.id LIMIT 1",
	
	'select_next_post'	=>
		"SELECT id, post_path, title, published 
		FROM posts 
		WHERE published > :published
			ORDER BY published ASC
			LIMIT 1",
	
	'select_prev_post'	=> 
		"SELECT id, post_path, title, published
		FROM posts
		WHERE published < :published
			ORDER BY published DESC
			LIMIT 1",
	
	'insert_post'		=>
		"INSERT INTO posts ( post_path, post_content, post_type, published )
		VALUES ( :path, :content, :type, :published ) 
		ON CONFLICT( post_path ) 
		DO UPDATE SET 
			post_content	= excluded.post_content
			post_type	= excluded.post_type
			published	= excluded.published;",
	
	'update_post'		=>
		"UPDATE posts SET
			post_path	= :path,
			post_content	= :content,
			post_type	= :type,
			published	= :published
		 WHERE id = :id",
	
	'delete_post'		=> "DELETE FROM posts WHERE id = :id",
	
	'list_recent'		=>
		"SELECT * FROM posts
		WHERE published IS NOT NULL
		ORDER BY published DESC
			LIMIT :limit",
		
	'archive'		=> 
		"SELECT p.*,
			GROUP_CONCAT( t.slug ) AS tag_slugs,
			GROUP_CONCAT( t.term ) AS tag_terms 
			FROM posts p
			LEFT JOIN post_tags pt ON p.id = pt.post_id
			LEFT JOIN tags t ON pt.tag_slug = t.slug
			WHERE {where} p.published IS NOT NULL
			GROUP BY p.id
			ORDER BY p.published DESC
			LIMIT :limit OFFSET :offset"
	];
	
	/**
	 *  Page constructor
	 *  
	 *  @param Config		$config		Configuration settings
	 *  @param Database		$dbh		Content storage
	 *  @param HookRegistry		$registry	Event runner
	 */
	public function __construct(
		private readonly Config		$config,
		private readonly Database	$dbh,
		private readonly HookRegistry	$registry
	) {
		$this->db_profile	= 'bare';
	}
	
	private function select_for_archive( ?int $year, ?int $month, ?int $day ) : string {
		$where = [];
		if ( null !== $year ) { $where[]	= "strftime( '%Y', p.published ) = :year"; }
		if ( null !== $month ) { $where[]	= "strftime( '%m', p.published ) = :month"; }
		if ( null !== $day ) { $where[]		= "strftime( '%d', p.published ) = :day"; }
		
		$sql = \implode( ' AND ', $where );
		if ( !empty( $sql ) ) { $sql .= ' AND'; }
		
		return \strtr( static::SQL['archive'], [ '{where}' => $sql ] );
	}
	
	/**
	 *  Lookup post by full archive path
	 */
	#[Hook( name : 'post.lookup', priority : 10 )]
	public function lookup( string $event, HookResult $result, array $args ) : HookResult {
		$path	= $args['path'] ?? null;
		if ( !$path ) { return $result; }
		
		$rows	= 
		$this->dbh->result_exec(
			sql	: static::SQL['select_by_path'],
			profile	: $this->db_profile,
			params	: [ 'path' => $path ],
			rtype	: 'results'
		);
		
		if ( empty( $rows ) ) { 
			return $result->with_data( [ 'post_found' => false ] ); 
		}
		
		$post	= $rows[0];
		
		return $result->with_data( [
			'post_found'	=> true,
			'post'		=> $post,
			'tag_slugs'	=> $post['tag_slugs'],
			'tag_terms'	=> $post['tag_terms'],
		] );
	}
	
	#[Hook( name : 'post.archive_lookup', priority : 1 )]
	public function archive_lookup( string $event, HookResult $result, array $args ) : HookResult {
		$year	= $args['year']		?? null;
		$month	= $args['month']	?? null;
		$day	= $args['day']		?? null;
		$limit	= $args['limit']	?? 10;
		$page	= $args['page'] 	?? 1;
		
		$offset	= ( $page - 1 ) * $limit;
		$sql	= $this->select_for_archive( $year, $month, $day );
		$params	= [
			'year'		=> $year,
			'day'		=> $day,
			'limit'		=> $limit,
			'offset'	=> $offset
		];
		$params = \array_filter( $params, fn( $v ) => null !== $v );
		$rows	= 
		$this->dbh->result_exec(
			sql	: $sql,
			profile	: $this->db_profile,
			params	: $params,
			rtype	: 'results'
		);
		
		return $result->with_data( [ 'posts' => $rows ] );
	}
	
	#[Hook( name : 'post.index_lookup', priority : 1 )]
	public function index_lookup( string $event, HookResult $result, array $args ) : HookResult {
		$limit	= $args['limit']	?? 10;
		$page	= $args['page'] 	?? 1;
		
		$offset	= ( $page - 1 ) * $limit;
		$rows	= 
		$this->dbh->result_exec(
			sql	: static::SQL['select'],
			profile	: $this->db_profile,
			params	: [
				'limit'		=> $limit,
				'offset'	=> $offset
			],
			rtype	: 'results'
		);
		
		return $result->with_data( [ 'posts' => $rows ] );
	}
	
	/**
	 *  New post
	 */
	#[Hook( name : 'post.create', priority : 10 )]
	public function create( string $event, HookResult $result, array $args ): HookResult {
		$path		= $args['path']		?? null;
		$content	= $args['content']	?? null;
		
		if ( !$path || !$content ) { return $result; }
		
		$type		= $args['type']		?? '';
		$published	= $args['published']	?? null;
		
		$id		= 
		$this->dbh->result_exec(
			sql	: static::SQL['insert_post'],
			profile	: $this->db_profile,
			params	: [
				'path'		=> $path,
				'content'	=> $content,
				'type'		=> $type,
				'published'	=> $published
			],
			rtype	: 'insert'
		);
		
		return $result->with_data( [
			'post_created'	=> true,
			'post_id'	=> $id,
			'post'		=> [
				'id'		=> $id,
				'post_path' 	=> $path,
				'post_type'	=> $type,
				'post_content'	=> $content,
				'published' 	=> $published,
				'title'		=> $args['title'] ?? ''
			],
			'tags'		=> $args['tags'] ?? []
		] );
	}
	
	/**
	 *  Modify post
	 */
	#[Hook( name : 'post.update', priority : 1 )]
	public function update( string $event, HookResult $result, array $args ) : HookResult {
		
		$post		= $result->data['post'] ?? null;
		if ( !$post ) { return $result; }
		
		$path		= $args['path']		?? $post['post_path'];
		$content	= $args['content']	?? $post['post_content'];
		$type		= $args['type']		?? $post['post_type'];
		$published	= $args['published']	?? $post['published'];
		
		$this->dbh->result_exec(
			sql	: static::SQL['update_post'],
			profile	: $this->db_profile,
			params	: [
				'id'		=> $post['id'],
				'path'		=> $path,
				'content'	=> $content,
				'type'		=> $type,
				'published'	=> $published
			]
		);
		
		return $result->with_data( [
			'post_updated'	=> true,
			'post'		=> [
				'id'		=> $post['id'],
				'post_path'	=> $path,
				'post_type'	=> $type,
				'post_content'	=> $content,
				'published'	=> $published,
				'title'		=> $args['title'] ?? $post['title']
			],
			'tags'		=> $args['tags'] ?? $result->data['tags'] ?? []
		] );
	}
	
	/**
	 *  Remove post
	 */
	#[Hook( name : 'post_delete', priority : 1 )]
	public function delete( string $event, HookResult $result, array $args ) : HookResult {
		
		$post = $result->data['post'] ?? null;
		if ( !$post ) { return $result; }
		$post_id	= ( int ) $post['id'];
		
		$this->dbh->result_exec(
			sql	: static::SQL['delete_post'],
			profile	: $this->db_profile,
			params	: [ 'id' => $post_id ]
		);
		
		return $result->with_data( [ 'post_deleted' => true, 'post_id' => $post_id ] );
	}
	
	/**
	 *  Recent posts (front page, feed etc...)
	 */
	#[Hook( name : 'post_list_recent', priority : 1 )]
	public function list_recent( string $event, HookResult $result, array $args ) : HookResult {
		$limit	= $args['limit'] ?? 10;
		$rows	= 
		$this->dbh->result_exec(
			sql	: static::SQL['list_recent'],
			profile	: $this->db_profile,
			params	: [ 'limit' => $limit ],
			rtype	: 'results'
		);
		
		return $result->with_data( [ 'posts_recent' => $rows ] );
	}
	
	/**
	 *  Posts by tag
	 */
	#[Hook( name : 'post_list_by_tag', priority : 1 )]
	public function list_by_tag( string $event, HookResult $result, array $args ) : HookResult {
		$slug	= $args['tag'] ?? null;
		if ( !$slug ) { return $result; }
		
		$rows	= 
		$this->dbh->result_exec(
			sql	: static::SQL['select_by_tag'],
			profile	: $this->db_profile,
			params	: [ 'slug' => $slug ],
			rtype	: 'results'
		);
		
		return $result->with_data( [
			'posts_by_tag' => $rows
		] );
	}
	
	#[Hook( name : 'post.next_prev', priority : 1 )]
	public function next_prev(string $event, HookResult $result, array $args): HookResult {
		$post	= $result->data['post'] ?? null;
		if ( !$post ) { return $result; }
		
		$published = $post['published'];
		
		// Previous post
		$prev = $this->dbh->result_exec(
			sql	: static::SQL['select_prev_post'],
			profile	: $this->db_profile,
			params	: [ 'published' => $published ],
			rtype	: 'row'
		);
		
		// Next post
		$next = $this->dbh->result_exec(
			sql	: static::SQL['select_next_post'],
			profile	: $this->db_profile,
			params	: ['published' => $published],
			rtype	: 'row'
		);
		
		// Nothing to page?
		if ( !$prev && !$next ) { return $result; }
		
		return $result->with_data( [
			'prev_post' => $prev,
			'next_post' => $next
		] );
	}
}


/**
 *  @class Import existing text-file posts into database
 */
#[HookContainer]
class PostImport {
	
	/**
	 *  Import constructor
	 *  
	 *  @param Config		$config		Configuration settings
	 *  @param Database		$dbh		Content storage
	 */
	public function __construct(
		private readonly Config		$config,
		private readonly Database	$dbh
	) {
		$this->db_profile = 'bare';
	}
	
	/**
	 *  Process entry extension, defaults to '.md'
	 *  
	 *  @return string
	 */
	private function entry_ext() : string {
		static $ext;
		$ext		??= '.' . 
		\ltrim( \strtolower( $this->config->setting( 'entry_ext', 'md' ) ), '.' );
		
		return $ext;
	}
	
	/**
	 *  Load entries
	 *  
	 *  @param string	$base	Search directory
	 *  @return array
	 */
	private function entry_files( string $base ) : array {
		$iterator = Storage::files_as_iterator( $base );
		if ( empty( $iterator ) ) { return []; }
		
		$files	= [];
		$ext	= $this->entry_ext();
		$eext	= \ltrim( $ext, '.' );
		$rext	= '/^.+\.' . $eext  . '$/i';
		$filter	= 
		new \CallbackFilterIterator(
			$iterator,
			fn( $finfo ) => 
				$finfo->isFile()	&& 
				$finfo->getSize() > 0	&& 
				0 === \strcasecmp( $eext, $finfo->getExtension() )
		);
		
		foreach ( $filter as $finfo ) {
			$files[] = [
				'slug'		=> $finfo->getBasename( $ext ),
				'path'		=> $finfo->getPathname(),
				'mtime'		=> $finfo->getMTime(),
			];
		}
		
		return $files;
	}
	
	/**
	 *  Process metadata from a given line as an array
	 *  
	 *  @param string	$line	Raw line entry
	 *  @param array	$meta	Metadata storage
	 *  @return			True if this line contained metadata
	 */
	private function entry_meta( string $line, array &$meta ) : bool {
		if ( \str_contains( $line, ':' ) ) { return false; }
		
		[ $key, $value ] = \array_map( 'trim', \explode( ':', $line, 2 ) );
		if ( '' === $key  ) { return false; }
		
		$value		??= '';
		$key		=  \strtolower( $key );
		
		if ( isset( $meta[$key] ) ) {
			$meta[$key]	= ( array ) $meta[$key];
			$meta[$key][]	= $value;
			return true;
		}
		
		$meta[$key]	= $value;
		return true;
	}
	
	/**
	 *  Load file information, including metadata
	 *  
	 *  @param string	$path		Full file location
	 *  @param string	$meta_lines	Maximum number of lines to scan for metadata
	 *  @return array
	 */
	private function entry_import( string $path, int $meta_lines ) : ?array {
		if ( @!\is_readable( $path ) ) { return null; }
		
		$raw	= @\file( $path, \FILE_IGNORE_NEW_LINES );
		if ( false === $raw ) { return null; }
		
		$raw	= Text::trim_lines( $raw );
		if ( empty( $raw ) ) { return null; }
		
		$meta	= [];
		$start	= 0;	// Body start
		
		// Limit meta search to maximum number of lines in the entry
		$rcount	= count( $raw );
		$mcount	= \min( $meta_lines, $rcount );
		
		// Top metadata
		for ( $i = 1; $i < $mcount; $i++ ) {
			$line	= \trim( $raw[$i] );
			if ( '' === $line ) {
				$start = $i + 1;
				break;
			}
			
			if ( $this->entry_meta( $line, $meta ) ) { continue; }
			
			$start = $i;
			break;
		}
		
		// Bottom metadata
		$cut	= $rcount;
		for ( $i = $rcount - 1; $i >= $start; $i-- ) {
			$line	= \trim( $raw[$i] );
			if ( '' === $line ) { continue; }
			
			if ( $this->entry_meta( $line, $meta ) ) {
				$cut = $i;
				continue;
			}
			
			break;
		}
		
		// Ensure title exists at least as the first line, if not explicitly set
		if ( !isset( $meta['title'] ) ) {
			if ( isset( $raw[0] ) ) {
				$meta['title']	= \trim( \array_shift( $raw ) );
				$start		= \max( 0, $start - 1 );
				$cut		= \max( 0, $cut - 1 );
			} else {
				$meta['title'] = 
				$this->language->term( 'untitled', '(Untitled)' );
			}
		}
		
		// Ensure tags key exists
		$meta['tags']	??= [];
		
		// Path as slug
		$meta['slug']	= \pathinfo( $path, \PATHINFO_FILENAME );
		
		// Extract between starting and ending metadata
		$text		= \array_slice( $raw, $start, $cut - $start );
		$text		= Text::trim_lines( $text );
		$body		= \implode( "\n", $text );
		
		return [ 'meta' => $meta, 'body' => $body ];
	}
	
	/**
	 *  Post stamp date formatting helper
	 *  
	 *  @param array	$post	Populated stamp in year, month, day format
	 */
	private function entry_date( array $post ) : \DateTime {
		return new \DateTime( "{$post['year']}-{$post['month']}-{$post['day']} 00:00:00" );
	}
	
	/**
	 *  Paged entry index with detailed info
	 *  
	 *  @param string	$dir	Search directory
	 *  @param DateTime	$start	Starting date for archive
	 *  @param DateTime	$end	Ending date for archive
	 *  @param int		$page	Current page index, defaults to 1
	 *  @param int		$limit	Maximum number of files
	 *  @return array
	 */
	private function entry_index( string $dir, \DateTime $start, \DateTime $end, int $page, int $limit ) : array {
		$files	= $this->entry_files( $dir );
		if ( empty( $files ) ) { 
			return [
				'entries'	=> [],
				'total_entries'	=> 0,
				'total_pages'	=> 1,
			]; 
		}
		
		$files	= 
		\array_filter(
			$files,
			fn( $p ) => 
			$this->entry_date( $p ) >= $start && $this->entry_date( $p ) < $end
		);
		
		// Nothing in this date range?
		if ( empty( $files ) ) {
			return [
				'entries'	=> [],
				'total_entries'	=> 0,
				'total_pages'	=> 1,
			];
		}
		
		// Sort newest -> oldest
		\usort( $files, fn( $a, $b ) => $b['mtime'] <=> $a['mtime'] );
		
		$page	= \min( 1, $page );
		$total	= count( $files );
		$pcount	= \max( 1, ( int ) \ceil( $total / $limit ) );
		$lines	= ( int ) $this->config->setting( 'entry_meta_lines', 6 );
		
		// Paginate
		$offset	= ( $page - 1 ) * $limit;
		$slice	= \array_slice( $files, $offset, $limit );
		
		// Load only the entries needed for this page
		$entries = 
		\array_values( \array_filter(
			\array_map( fn( $f ) => $this->entry_import( $f['path'] ), $slice, $lines ),
			fn( $e ) => $e !== null
		) );
		
		return [
			'entries'	=> $entries,
			'total_entries'	=> $total,
			'total_pages'	=> $pcount,
		];
	}
	
	/**
	 *  Path-to-date helper
	 *  
	 *  @param string	$path		Procesing path in 'year/month/date' format
	 *  @return string|null
	 */
	private function extract_path_pub( string $path ) : string|null {
		$parts		= \explode( \DIRECTORY_SEPARATOR, $path );
		$count		= count( $parts );
		
		$year 		= $parts[$count - 4] ?? null;
		$month		= $parts[$count - 3] ?? null;
		$day		= $parts[$count - 2] ?? null;
		
		// We have all path components?
		return ( $year && $month && $day ) 
			? "{$year}-{$month}-{$day} 00:00:00" // Midnight on the same day
			: null;
	}
	
	/**
	 *  Extract date from /year/month/day/slug format or default to published field
	 *  
	 *  @param array	$meta	Imported file metadata
	 *  @param string	$path	File path on disk
	 *  @return string|null
	 */
	private function extract_pub( array $meta, string $path ) : string|null {
		$published	= $meta['published'] ?: null;
		return ( $published )
			? $this->extract_path_pub( $published )
			: $this->extract_path_pub( $path );
	}
	
	/**
	 *  Scan by dated limited range
	 */
	#[Hook( name : 'post.file_index', priority : 1 )]
	public function scan_index( string $event, HookResult $result, array $args ) : HookResult {
		$base	= $args['base']		?? null;
		$start	= $args['start']	?? null;
		
		if ( $base && $start ) {
			$end	= $args['end']		?? new DateTime( 'now' );
			$limit	= $args['limit']	?? 10;
			$page	= ( int ) ( $args['page'] ?? 1 );

			$files	= $this->entry_index( $base, $start, $end, $page, $limit );
			return $result->with_data( [
				'import_index'	=> true,
				'import_files'	=> $files
			] );
		}
		return $result;
	}
	
	/**
	 *  Scan directory and collect files
	 */
	#[Hook( name : 'post.import.scan', priority : 90 )]
	public function import_scan( string $event, HookResult $result, array $args ) : HookResult {
		// Prior run?
		$files	= $result->data['import_files'] ?? ( $args['import_files'] ?? [] );
		if ( $files ) { return $result; }
		
		$base	= $args['base'] ?? null;
		if ( !$base ) {
			return $result->with_data( [ 'import_scan' => false ] );
		}
		
		$files	= $this->entry_files( $base );
		
		return $result->with_data( [
			'import_scan'	=> true,
			'import_files'	=> $files
		] );
	}
	
	/**
	 *  Parse metadata + body for each file
	 */
	#[Hook( name : 'post.import.parse', priority : 50 )]
	public function parse_imported( string $event, HookResult $result, array $args ) : HookResult {
		
		$files = $result->data['import_files'] ?? [];
		if ( !$files ) { return $result; }
		
		$parsed = [];
		$lines	= ( int ) $this->config->setting( 'entry_meta_lines', 6 );
		foreach ( $files as $file ) {
			$entry		= $this->entry_import( $file['path'], $lines );
			if ( !$entry ) { continue; }
			
			$core		= [ 'title' => '', 'slug' => '', 'tags' => '' ];
			$meta		= $entry['meta'];
			$body		= $entry['body'];
			$published	= $this->extract_pub( $meta, $file['path'] );
			$parsed[]	= [
				'slug'		=> $meta['slug'],
				'title'		=> $meta['title'],
				'tags'		=> $meta['tags'],
				'content'	=> $body,
				'published'	=> $published,
				'path'		=> $file['path'],
				'meta'		=> \array_diff_key( $meta, $core )
			];
		}
		
		return $result->with_data( [
			'import_parsed'		=> true,
			'import_entries'	=> $parsed
		] );
	}
	
	/**
	 *  Bulk insert posts to database
	 */
	#[Hook( name : 'post.import.insert_posts', priority : 30 )]
	public function insert_posts( string $event, HookResult $result, array $args ) : HookResult {
		$entries = $result->data['import_entries'] ?? [];
		if ( !$entries ) { return $result; }
		$inserted = [];
		
		foreach ( $entries as $entry ) {
			$post_path	= 
			$entry['published']
				? "/{$entry['published']}/{$entry['slug']}"
				: "/{$entry['slug']}";
			
			$id		= 
			$this->dbh->result_exec(
				sql	: PageHooks::SQL['insert_post'],
				profile	: $this->db_profile,
				params	: [
					'path'		=> $post_path,
					'content'	=> $entry['content'],
					'type'		=> 'blogpost',
					'published'	=> $entry['published']
				],
				rtype: 'insert'
			);

			$inserted[]	= [
				'id'	=> $id,
				'slug'	=> $entry['slug'],
				'tags'	=> $entry['tags']
			];
		}
		
		return $result->with_data( [
			'import_posts_inserted'	=> true,
			'import_post_ids'	=> $inserted
		] );
	}
	
	/**
	 *  Insert new tags + apply tags to posts
	 */
	#[Hook( name : 'post.import.tags', priority : 10 )]
	public function import_tags( string $event, HookResult $result, array $args ) : HookResult {
		$posts = $result->data['import_post_ids'] ?? [];
		if ( !$posts ) { return $result; }
		
		foreach ( $posts as $post ) {
			$post_id	= ( int ) $post['id'];
			$tags		= ( array ) ( $post['tags'] ?? [] ); 
			apply_post_tags( $post_id, $tags );
		}
		
		return $result->with_data( [
			'import_tags_applied' => true
		] );
	}
}


/**
 *  @class Session storage schema
 */
#[SchemaObject( name : 'sessions', database : 'sessions' )]
#[SchemaIndex( name : 'idx_session_user', columns : 'user_id', where : 'user_id IS NOT NULL' )]
#[SchemaIndex( name : 'idx_session_ip', columns : 'session_ip', where : 'session_ip IS NOT NULL' )]
#[SchemaIndex( name : 'idx_session_created', columns : 'created_at' )]
#[SchemaIndex( name : 'idx_session_updated', columns : 'updated_at' )]
#[SchemaIndex( name : 'idx_session_expires', columns : 'expires_at', where : 'expires_at IS NOT NULL' )]
final class SessionTable {
	#[SchemaField( type : SchemaType::STRING, is_nullable : false, is_primary : true )]
	public string	$basename;
	
	#[SchemaField( type : SchemaType::STRING, is_nullable : false, is_primary : true )]
	public string	$session_id;
	
	#[SchemaField( type : SchemaType::INTEGER )]
	public ?int	$user_id;
	
	#[SchemaField( type : SchemaType::STRING )]
	public ?string	$session_ip;
	
	#[SchemaField( type : SchemaType::TEXT, collate : SchemaCollate::CASE_INSENSITIVE )]
	public string	$session_data;
	
	#[SchemaField( type : SchemaType::DATETIME )]
	public string	$created_at;
	
	#[SchemaField( type : SchemaType::DATETIME )]
	public string	$updated_at;
	
	#[SchemaField( type : SchemaType::DATETIME )]
	public ?string	$expires_at	= null;
}


/**
 *  @class Register session activity with PHP handler
 */
#[HookHandler]
class SessionRegister {
	
	public function __construct( private readonly Log $logger ) {}
	
	/**
	 *  Set session handler functions
	 */
	#[Hook( name : 'session.handler.register', priority: 100 )]
	public function register_handler( string $event, HookResult $result, array $args ): HookResult {
		static $registered;
		
		if ( $registered ) {
			return $result->with_data( [ 'session_handler_ready' => true ] );
		}
		
		$handler	= Container::instance()->get( Sessions::class );
		$registered	= 
		\session_set_save_handler( 
			[ $handler, 'open' ], 
			[ $handler, 'close' ], 
			[ $handler, 'read' ], 
			[ $handler, 'write' ], 
			[ $handler, 'destroy' ], 
			[ $handler, 'gc' ], 
			[ $handler, 'create_id' ], 
			[ $handler, 'validate_id' ], 
			[ $handler, 'update_timestamp' ] 
		);
		if ( $registered ) {
			return $result->with_data( [ 'session_handler_ready' => true ] );
		}
		
		return $result
			->add_error( 'Failed to register session handler from Sessions class' )
			->with_data( [ 'session_handler_ready' => false ] );
	}
	
	#[Hook( name : 'session.open', priority : 1 )]
	public function session_open( string $event, HookResult $result, array $args ) : HookResult {
		return $result->with_data( [ 'session_state' => SessionState::Opened ] );
	}
	
	#[Hook( name : 'session.close', priority : 1 )]
	public function session_close( string $event, HookResult $result, array $args ) : HookResult {
		return $result->with_data( [ 'session_state' => SessionState::Closed ] );
	}
	
	#[Hook( name : 'session.id.validate', priority : 1 )]
	public function session_id_validate( string $event, HookResult $result, array $args ) : HookResult {
		$session_id = $result->data['session_id'] ?? ( $args['session_id'] ?? '' );
		if ( empty( $session_id ) || \is_array( $session_id ) ) {
			return $result->with_data( [ 'session_id_valid' => false ] );
		}
		
		$valid = \preg_match( '/^[a-f0-9]{64}$/', ( string ) $session_id ) === 1;
		return $result->with_data( [ 'session_id_valid' => $valid ] );
	}
	
	#[Hook( name : 'session.start', priority : 90 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$name	= $result->data['cookie_name'] ?? ( $args['cookie_name'] ?? null );
		if ( null === $name ) { return $result->add_error( 'Session initialization called without cookie name' ); }
		
		if ( \session_status() === \PHP_SESSION_NONE ) {
			if ( \headers_sent( $file, $line ) ) {
				$msg	= 
				"Cannot start session: headers already sent by {$file} on line {$line}";
				
				$this->logger->error( $msg );
				return $result
					->add_error( $msg )
					->with_data( [ 'session_state' => SessionState::Error ] );
			}
			
			try {
				if ( !\session_start( [ 
					'name'		=> $name,
					'lazy_write'	=> 1
				] ) ) { // Something else went wrong
					$msg	= "Session failed to start";
					$this->logger->error( $msg );
					return $result->add_error( $msg );
				}
				
				$this->logger->debug( "Session started: " . \session_id() );
				
			} catch ( \Throwable $e ) {
				$msg	= 
				"Session error: {$e->getMessage()}";
				
				$this->logger->error( $msg );
				return $result
					->add_error( $msg )
					->with_data( [ 'session_state' => SessionState::Error ] );
			}
		}
		
		return $result->with_data( [ 'session_state' => SessionState::Ready ] );
	}
}


/**
 *  @class Session cookie base settings
 */
#[HookHandler]
class SessionCookie {
	
	public function __construct( 
		private readonly	Config		$config,
		private readonly	Database	$dbh,
		private readonly	HookRegistry	$registry
	) {}
	
	private function get_request( HookResult $result ) : Request {
		$request	= 
		$result->data['request']		?? 
			$this->registry->values( 'request' );
		
		if ( !$request instanceof Request ) {
			$request = Container::instance()->get( Request::class );
		}
		return $request;
	}
	
	/**
	 *  Resolve cookie parameters
	 */
	private function cookie_options(
		HookResult	$result,
		array		$args = []
	) : array {
		$request = $this->get_request( $result );
		return [
			// Only applicable if hosting off a subdirectory
			'path'		=> 
			$result->data['cookie_path']
				?? $args['cookie_path']
				?? $this->config->setting( 'cookie_path', '/' ),
			
			// Custom realm or default to request domain
			'domain'	=> 
			$result->data['cookie_domain']
				?? $args['cookie_domain']
				?? $request->host_effective,
			
			// Always set secure when over TLS
			'secure' => $result->data['cookie_secure']
				?? $args['cookie_secure']
				?? $request->is_tls,
				
			// Usually good reasons to make this true, bad resons to make it false
			'httponly' => true,
			
			// This shouldn't be changed unless there's a very good reason
			'samesite' => $result->data['cookie_samesite']
				?? $args['cookie_samesite']
				?? $this->config->setting( 'cookie_samesite', 'Strict' )
		];
	}
	
	#[Hook( name : 'session.cookie.config', priority : 100 )]
	public function config( string $event, HookResult $result, array $args ) : HookResult {
		
		$params = $this->cookie_options( $result, $args );
		
		// Apply PHP cookie defaults
		\session_set_cookie_params(  $params );
		
		// Store resolved values for downstream hooks
		return $result->add_data( [
			'cookie_path'		=> $params['path'],
			'cookie_domain'		=> $params['domain'],
			'cookie_secure'		=> $params['secure'],
			'cookie_samesite'	=> $params['samesite']
		] );
	}
	
	#[Hook( name : 'session.cookie_read', priority : 1 )]
	public function cookie_init( string $event, HookResult $result, array $args ) : HookResult {
		
		$params = $this->cookie_options( $result, $args );
		
		// Resolve cookie name
		$name	= 
		$args['cookie_name'] ?? ( 
			$result->data['cookie_name'] ?? 
			$this->config->setting( 'cookie_name', 'SID' ) 
		);
		
		// Read raw cookie value 
		$raw = $_COOKIE[$name] ?? null;
		
		// Normalize session ID
		$session_id = null;
		$session_id = 
		( $raw && \is_string( $raw ) && \preg_match('/\A[a-f0-9]{64}\z/i', $raw ) )
			? $raw	: null;
		
		// Resolve basename ( ASCII host )
		$basename	=
		$args['basename'] ?? ( 
			$result->data['basename'] ?? 
			$this->get_request( $result )->host_ascii
		);
		
		// Populate pipeline
		return $result->add_data( [
			'cookie_name'	=> $name,
			'cookie_path'	=> $params['path'],
			'cookie_domain'	=> $params['domain'],
			'basename'	=> $basename,
			'cookie_raw'	=> $raw,
			'session_id'	=> $session_id
		]);
	}
	
	#[Hook( name : 'session.cookie_write', priority : 1 )]
	public function set( string $event, HookResult $result, array $args ) : HookResult {
		// Resolve cookie name
		$name		=
		$result->data['cookie_name'] ?? ( 
			$args['cookie_name'] ?? 
			$this->config->setting( 'cookie_name', 'SID' )
		);
		
		$params		= $this->cookie_options( $result, $args );
		
		// Resolve cookie parameters ( from cookie.config )
		$path		= $params['path'];
		$domain		= $params['domain'];
		$is_secure	= $params['secure'];
		$is_same	= $params['samesite'];
		
		// Check session ID to write
		$session_id	= $result->data['session_id'] ?? null;
		
		// Check if lifecycle marked session invalid
		$invalid	= $result->data['session_invalid'] ?? false;
		
		// If invalid, delete cookie
		if ( $invalid ) {
			$written = 
			\setcookie( $name, $session_id, [
				'expires'	=> time() - 3600,
				'path'		=> $path,
				'domain'	=> $domain,
				'secure'	=> $is_secure,
				'httponly'	=> true,
				'samesite'	=> $is_same
			] );
			
			return $result->add_data( [ 
				'cookie_written'	=> $written, 
				'cookie_value'		=> $written ? $session_id : null
			] );
		}
		
		// If no session, nothing to write
		if ( !$session_id ) {
			return $result->add_data( [ 'cookie_written' => false ] );
		}
		
		// If cookie already matches, do nothing 
		$raw	= $result->data['cookie_raw'] ?? null;
		if ( $raw === $session_id ) {
			return $result->add_data( [ 'cookie_written' => false ] );
		}
		
		// Write the custom session cookie 
		\setcookie(
			$name,
			$session_id,
			[
				'expires'	=> $result->data['expires_at'] ?? 0,
				'path'		=> $path,
				'domain'	=> $domain,
				'secure'	=> $is_secure,
				'httponly'	=> true,
				'samesite'	=> $is_same
			]
		);
		
		return $result->add_data( [
			'cookie_written'	=> true,
			'cookie_value'		=> $session_id
		] );
	}
	
	#[Hook( name : 'session.cookie_delete', priority : 1 )]
	public function remove( string $event, HookResult $result, array $args ) : HookResult {
		// Resolve cookie name
		$name =
		$result->data['cookie_name'] ?? (
			$args['cookie_name'] ?? 
			$this->config->setting( 'cookie_name', 'SID' )
		);
		
		$params		= $this->cookie_options( $result, $args );
		
		// Resolve cookie parameters (from cookie.config)
		$path		= $params['path'];
		$domain		= $params['domain'];
		$is_secure	= $params['secure'];
		$is_same	= $params['samesite'];
		
		// Delete the cookie
		\setcookie( $name, '', [
			'expires'	=> time() - 3600,
			'path'		=> $path,
			'domain'	=> $domain,
			'secure'	=> $is_secure,
			'httponly'	=> true,
			'samesite'	=> $is_same
		] );
		
		return $result->add_data( [ 'cookie_deleted' => true ] );
	}
}


/**
 *  @class Session parameter integrity check helpers
 */
#[HookHandler]
class SessionValidate {
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	/**
	 *  @var string Current host
	 */
	private readonly string $basename;
	
	public const SQL = [
		// Load session row
		'select_session' =>
		"SELECT user_id, expires_at, updated_at, basename, session_ip
			FROM sessions WHERE basename = :basename 
				AND session_id = :sid LIMIT 1;",
	];
	
	public function __construct(
		private readonly	Config		$config,
		private readonly	Database	$dbh,
		private readonly	Request		$request
	) {
		$this->sess_db_profile	= $this->config->setting( 'sess_db_profile', 'sessions' );
		$this->basename		= $this->request->host_ascii;
	}
	
	/**
	 *  Session validation initialization
	 */
	#[Hook( name : 'session.validate.init', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= 
		$result->data['session_id'] ?? ( $args['session_id'] ?? \session_id() );
		
		// No active session to validate
		if ( !$session_id ) { return $result; }
		if ( \preg_match( '/^[a-f0-9]{64}$/i', $session_id ) !== 1 ) {
			return $result;
		}
		
		$basename	= 
		$result->data['basename'] ?? ( $args['basename'] ?? $this->basename );
		return $result->add_data( [
			'session_id'	=> $session_id,
			'basename'	=> $basename,
			'require_user'	=> $args['require_user'] ?? false // User required?
		] );
	}
	
	/**
	 *  Load session data
	 */
	#[Hook( name : 'session.validate.load', priority : 50 )]
	public function load( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? null;
		if ( null === $session_id ) { return $result; }
		
		$basename	= 
		$result->data['basename'] ?? ( $args['basename'] ?? $this->basename );
		
		$row		= 
		$this->dbh->result_exec(
			sql	: static::SQL['select_session'],
			profile	: $this->sess_db_profile,
			params	: [ 'basename' => $basename, 'sid' => $session_id ],
			rtype	: 'row'
		);
		
		if ( !$row ) { return $result; }
		
		return $result->add_data( [ 'db_session' => $row ] );
	}
	
	/**
	 *  Check data validation
	 */
	#[Hook( name : 'session.validate.check', priority : 30 )]
	public function check( string $event, HookResult $result, array $args ) : HookResult {
		$row	= $result->data['db_session'] ?? null;
		if ( null === $row || !\is_array( $row ) ) { return $result; }
		
		// Check expiration, if present
		if ( 
			!empty( $row['expires_at'] )			&& 
			( int ) $row['expires_at'] <= time() 
		) { 
			return $result->add_data( [
				'valid'		=> false,
				'session_state'	=> SessionState::Expired
			] ); 
		}
		
		// If route requires authentication ( in plugins )
		$req		= $result->data['require_user'] ?? null;
		$user_id	= $row['user_id'] ?? null;
		
		$result		= 
		$result->add_data( [
			'expires_at'	=> $row['expires_at'],
			'updated_at'	=> $row['updated_at'],
			'basename'	=> $row['basename'],
			'session_ip'	=> $row['session_ip']
		] );
		
		// No user needed? Send as-is
		if ( !$req ) {
			return $result->add_data( [
				'valid'		=> true,
				'user_id'	=> $user_id
			] );
		}
		
		return match( true ) {
			// Must be bound to a user
			empty( $user_id )	=>
			$result->add_data( [
				'valid'		=> false,
				'user_id'	=> null,
				'session_state'	=> SessionState::NoUser
			] ),
			
			// Must have user payload
			( 
				!isset( $_SESSION['user'] ) 			||
				$user_id != $_SESSION['user']['user_id'] 
			)			=> 
			$result->add_data( [
				'valid'		=> false,
				'user_id'	=> null,
				'session_state'	=> SessionState::NoData
			] ),
			
			// Must have privilege map, even if empty
			( !isset( $_SESSION['user']['privileges'] ) )
						=>
			$result->add_data( [ 
				'valid'		=> false , 
				'user_id'	=> $user_id,
				'session_state'	=> SessionState::NoPrivilege
			] ),
			
			default		=> 
			$result->add_data( [ 
				'valid'		=> true, 
				'user_id'	=> $user_id,
				'session_state'	=> SessionState::Valid
			] )
		};
	}
	
	/**
	 *  Finish validation
	 */
	#[Hook( name : 'session.validate.finish', priority : 10 )]
	public function finish( string $event, HookResult $result, array $args ) : HookResult {
		// Fill empty
		return $result->add_data( [
			'session_id'	=> $result->data['session_id'],
			'session_state'	=> 
			$result->data['session_state']?? SessionState::None,
			
			'valid'		=> $result->data['valid']	?? false,
			'user_id'	=> $result->data['user_id']	?? null,
			'expires_at'	=> $result->data['expires_at']	?? null,
			'updated_at'	=> $result->data['updated_at']	?? null,
			'basename'	=> $result->data['basename']	?? null,
			'session_ip'	=> $result->data['session_ip']	?? null
		] );
	}
}


/**
 *  @class Update session expiration on activity
 */
#[HookHandler]
class SessionTouch {
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	/**
	 *  @var int Session expiration
	 */
	private readonly int $session_ttl;
	
	public const SQL = [
		// Update timestamps only
		'touch_session' =>
		"UPDATE sessions SET expires_at = {expires}, 
			 updated_at = {updated}
		WHERE session_id = :sid;",
	];
	
	/**
	 *  @example
	 *  $registry->run( 'session.touch', false, [] );
	 */
	public function __construct(
		private readonly	Config		$config,
		private readonly	Database	$dbh
	) {
		$this->sess_db_profile	= 
			$this->config->setting( 'sess_db_profile', 'sessions' );
		
		$this->session_ttl	= 
			$this->config-setting( 'session_ttl', 3600, 'int' );
	}
	
	/**
	 *  Initialize session touch
	 */
	#[Hook( name : 'session.touch.init', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? ( $args['session_id'] ?? \session_id() );
		if ( !$session_id ) {
			return $result->add_error( 'session.touch.init Called with no active session' );
		}
		
		return $result->add_data( [ 'session_id' => $session_id ] );
	}
	
	/** 
	 *  Update expires_at
	 */
	#[Hook( name : 'session.touch.update', priority : 10 )]
	public function update( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? null;
		if ( null === $session_id ) { return $result; }
		
		$db		= $this->dbh->get( $this->sess_db_profile );
		$sql		= 
		\strtr( static::SQL['touch_session'], [
			'{expires}'	=> $this->dbh->ttl_sql( $db, $this->session_ttl ),
			'{updated}'	=> $this->dbh->ttl_sql( $db, 0 )
		] );
		
		$this->dbh->result_exec(
			sql	: $sql,
			profile	: $this->sess_db_profile,
			params	:  [ 'sid' => $session_id ]
		);
		
		return $result->add_data( [ 'session_expires' => time() + $this->session_ttl ] );
	}
	
	/**
	 *  Finalize session touch hook
	 */
	#[Hook( name : 'session.touch.finish', priority : 1 )]
	public function finish( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? null;
		if ( null === $session_id ) { return $result; }
		
		return $result->add_data( [
			'session_id'		=> $session_id,
			'session_touched'	=> true,
			'ttl'			=> $this->session_ttl
		]);
	}
}


/**
 *  @class Update session expiration on activity
 */
#[HookHandler]
class SessionRefresh {
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	/**
	 *  @var int Session expiration
	 */
	private readonly int $session_ttl;

	public const SQL	= [
		// Update session expiration
		'update_session'	=> 
		"UPDATE sessions SET expires_at = {expires}, updated_at = {updated}
			WHERE basename = :basename AND session_id = :id;",
		
		// Regenerate session
		'refresh_session'=> 
		"UPDATE sessions SET session_id = :new_id,
			expires_at = {expires},
			updated_at = {updated}
		WHERE basename = :basename AND session_id = :old_id;"
	];
	
	public function __construct(
		private readonly	Config		$config,
		private readonly	Database	$dbh,
		private readonly	Request		$request
	) {
		$this->sess_db_profile	= 
			$this->config->setting( 'sess_db_profile', 'sessions' );
		
		$this->session_ttl	= 
			$this->config-setting( 'session_ttl', 3600, 'int' );
	}
	
	#[Hook( name : 'session.refresh.init', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		$old_id		= \session_id() ?? null;
		
		// Nothing to validate?
		if ( null === $old_id || null === $basename ) { return $result; }
		
		return $result->add_data( [
			'old_session_id'	=> \session_id(),
			'basename'		=> $basename
		] );
	}
	
	#[Hook( name : 'session.refresh.validate', priority : 20 )]
	public function validate( string $event, HookResult $result, array $args ) : HookResult {
		$old_id		= $result->data['old_session_id'] ?? null;
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		
		if ( null === $old_id || null === $basename ) { return $result; }
		
		$row		= 
		$this->dbh->result_exec(
			sql	: static::SQL['select_session'],
			profile	: $this->sess_db_profile,
			params	: [ 
				'basename'	=> $basename,
				'id'		=> $old_id
			],
			rtype	: 'row'
		);
		
		if ( !$row ) { 
			return $result->add_data( [ 'session_invalid' => true ] );
		}
		
		$now		= time();
		$expires	= ( int ) $row['expires_at'];
		if( $now >= $expires ) {
			return $result->add_data( [ 
				'session_invalid'	=> true,
				'session_state'		=> SessionState::Expired
			] );
		}
		
		$updated	= ( int ) $row['updated_at'];
		$regen_int	= $this->config->setting( 'session_regen', 1800, 'int' );
		if ( $now >= ( $updated + $regen_int ) ) {
			return $result->add_data( [ 
				'session_regenerate'	=> true 
			] );
		}
		
		return $result->add_data( [ 'session_refresh' => true ] );
	}
	
	/**
	 *  Regenerate session ID
	 */
	#[Hook( name : 'session.refresh.regenerate', priority : 10 )]
	public function regenerate( string $event, HookResult $result, array $args ) : HookResult {
		if ( 
			empty( $result->data['session_regenerate'] ) || 
			!empty( $result->data['session_invalid'] )
		) {
			return $result;
		}
		
		$old_id		= $result->data['old_session_id'] ?? null;
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		
		if ( null === $old_id || null === $basename ) { return $result; }
		
		\session_regenerate_id( true );
		
		$new_id 	= \session_id();
		$db		= $this->dbh->get( $this->sess_db_profile );
		
		$sql		= 
		\strtr( static::SQL['refresh_session'], [
			'{expires}'	=> $this->dbh->ttl_sql( $db, $this->session_ttl ),
			'{updated}'	=> $this->dbh->ttl_sql( $db, 0 )
		] );
		
		$this->dbh->result_exec(
			sql	: $sql,
			profile : $this->sess_db_profile,
			params  : [
				'basename'	=> $basename,
				'old_id'	=> $old_id,
				'new_id'	=> $new_id
			]
		);
		
		return $result->add_data( [
			'new_session_id'	=> $new_id,
			'session_expires'	=> time() + $this->session_ttl,
			'session_state'		=> SessionState::Regenerated
		] );
	}
	
	/**
	 *  Validate session row
	 */
	#[Hook( name : 'session.refresh.update', priority : 5 )]
	public function update( string $event, HookResult $result, array $args ) : HookResult {
		$state		= 
		$result->data['session_state'] ?? ( $args['session_state'] ?? SessionState::None );
		
		if (
			!empty( $result->data['session_regenerate'] )	||
			!empty( $result->data['session_invalid'] )	|| 
			!$state->go()
		) {
			return $result;
		}
		
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		$old_id	= $result->data['old_session_id'] ?? null;
	 	if ( null === $old_id || null === $basename ) { return $result; }
		
		$db	= $this->dbh->get( $this->sess_db_profile );
		$sql	= 
		\strtr( static::SQL['update_session'], [
			'{expires}' => $this->dbh->ttl_sql( $db, $this->session_ttl ),
			'{updated}' => $this->dbh->ttl_sql( $db, 0 )
		] );
		
		$this->dbh->result_exec(
			sql	: $sql,
			profile	: $this->sess_db_profile,
			params	: [
				'basename'	=> $basename,
				'id'		=> $old_id
			]
		);
		
		return $result->add_data( [
			'session_expires'	=> time() + $this->session_ttl,
			'session_state'		=> SessionState::Updated
		]);
	}
	
	#[Hook( name : 'session.refresh.finish', priority : 1 )]
	public function finish( string $event, HookResult $result, array $args ) : HookResult {
		if ( 
			empty( $result->data['old_session_id'] ) &&
			empty( $result->data['new_session_id'] ) 
		) {
			return $result;
		}
		
		return $result->add_data( [
			'session_state'		=> SessionState::Refreshed,
			'old_session_id'	=> $result->data['old_session_id'],
			'new_session_id'	=> 
			$result->data['new_session_id'] ?? $result->data['old_session_id']
		]);
	}
}

/**
 *  @class Session data handling
 */
#[HookHandler]
class SessionData {
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	/**
	 *  @var int Session expiration
	 */
	private readonly int $session_ttl;
	
	public const SQL = [
		
		// Check if session exists
		'select_session' =>
		"SELECT 1 FROM sessions WHERE session_id = :id 
			AND basename = :basename;",
		
		// Read session data
		'read_data' =>
		"SELECT session_data FROM sessions
			WHERE session_id = :id AND basename = :basename
			AND ( expires_at IS NULL OR expires_at > CURRENT_TIMESTAMP )
			LIMIT 1",
		
		'write_data'	=> 
		"INSERT INTO sessions (
			basename, session_id, user_id, session_ip,
			session_data, expires_at
		)
		VALUES (
			:basename, :id, :uid, :ip, :data,
			DATETIME( 'now', '+1 hour' )
		) ON CONFLICT( basename, session_id )
			DO UPDATE SET
				session_data	= excluded.session_data,
				session_ip	= excluded.session_ip,
				expires_at	= excluded.expires_at",
		
		'gc_session'	=>
		"DELETE FROM sessions
			WHERE expires_at IS NOT NULL
				AND expires_at <= CURRENT_TIMESTAMP 
				AND basename = :basename;"
	];
	
	/**
	 *  @example
	 *  $registry->run( 'session.destroy', false, [] );
	 */
	public function __construct(
		private readonly	Config		$config,
		private readonly	Database	$dbh,
		private readonly	Request		$request
	) {
		$this->sess_db_profile	= 
			$this->config->setting( 'sess_db_profile', 'sessions' );
		
		$this->session_ttl	= 
			$this->config-setting( 'session_ttl', 3600, 'int' );
	}
	
	/**
	 *  Get data from ID
	 */
	#[Hook( name : 'session.read', priority : 1 )]
	public function read( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? ( $args['session_id'] ?? \session_id() );
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		
		if ( null === $session_id || null === $basename ) { return $result; }
		
		$row = 
		$this->dbh->result_exec(
			sql	: static::SQL['read_data'],
			profile	: $this->sess_db_profile,
			params	: [ 'id' => $session_id, 'basename' => $basename ],
			rtype	: 'column'
		);
		
		if ( !$row ) { return $result->add_error( 'Session not found' ); }
		
		return $result->with_data( [ 
			'session_id'	=> $session_id,
			'session_data'	=> $row
		] );
	}
	
	/**
	 *  Write data to database
	 */
	#[Hook( name : 'session.write', priority : 1 )]
	public function write( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? ( $args['session_id'] ?? \session_id() );
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		
		if ( null === $session_id || null === $basename ) { 
			return $result->add_error( 'Session write called with no valid ID or basename' ); 
		}
		
		$data		= 
		$result->data['session_data'] ?? ( $args['session_data'] ?? null );
		if ( null === $data ) { return $result->add_error( 'Empty session data' ); }
		
		$user_id	= 
		$result->data['user_id'] ?? ( $args['user_id'] ?? ( $_SESSION['user']['user_id'] ?? null ) );
		
		$ip		= 
		$result->data['session_ip'] ?? ( $args['session_ip'] ?? ( $this->request->ip ?? null ) );
		
		$sql		= static::SQL['write_data'];
		$db		= $this->dbh->get( 'sessions' );
		$ok		= 
		$this->dbh->with_transaction( 
				$db, function( \PDO $dbh ) 
					use ( $basename, $session_id, $user_id, $sql, $data ) {
			$stmt	= $dbh->prepare( $sql );
			
			return $stmt->execute( [
				':basename'	=> $basename,
				':id'		=> $session_id,
				':uid'		=> $user_id,
				':ip'		=> $ip,
				':data'		=> $data
			] );
		} );
		
		return $result->add_data( [ 'session_write' => ( bool ) $ok ] );
	}
	
	#[Hook( name : 'session.gc', priority : 1 )]
	public function gc() {
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		
		if ( null === $session_id || null === $basename ) { 
			return $result->add_error( 'Session gc called with no valid basename' ); 
		}
		
		$sql		= static::SQL['gc_session'];
		$db		= $this->dbh->get( $this->sess_db_profile );
		$ok	=
		$this->dbh->with_transaction( $db, function( \PDO $dbh ) 
				use ( $basename, $sql ) {
			
			$stmt	= $dbh->prepare( $sql );
			return $stmt->execute( [ ':basename' => $basename ] );
		} );
		
		return $result->add_data( [ 'session_gc' => ( bool ) $ok ] );
	}
}


/**
 *  @class Delete active session
 */
#[HookHandler]
class SessionDestroy {	
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	public const SQL	= [
		// Delete session
		'delete_session' =>
		"DELETE FROM sessions WHERE session_id = :id 
			AND basename = :basename;",
	];
	
	public function __construct(
		private readonly	Config		$config,
		private readonly	Database	$dbh,
		private readonly	Request		$request
	) {
		$this->sess_db_profile	= 
			$this->config->setting( 'sess_db_profile', 'sessions' );
	}
	
	/**
	 *  Initialize destroy stage
	 */
	#[Hook( name : 'session.destroy.init', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= 
		$result->data['session_id'] ?? ( $args['session_id'] ?? \session_id() );
		
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		
		if ( null === $session_id || null === $basename ) { 
			return $result
				->with_data( [ 'session_state' => SessionState::Error ] )
				->add_error( 'Session destroy called with no valid ID or basename' ); 
		}
		
		return $result->add_data( [
			'session_id' 		=> $session_id,
			'basename'		=> $basename
		] );
	}
	
	/**
	 *  Validate session 
	 */
	#[Hook( name : 'session.destroy.validate', priority : 10 )]
	public function validate( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? null;
		$basename	= $result->data['basename'] ?? null;
		if ( null === $session_id || null === $basename ) { return $result; }
		
		$exists = 
		$this->dbh->result_exec(
			sql	: SessionValidate::SQL['select_session'],
			profile	: $this->sess_db_profile,
			params	: [ 'id' => $session_id, 'basename' => $basename ],
			rtype	: 'column'
		);
		
		// Already deleted?
		if ( !$exists ) { 
			return $result
				->with_data( [ 'session_state' => SessionState::Error ] )
				->add_error( 'Session not found' ); 
		}
		
		return $result;
	}
	
	/**
	 *  Delete session by ID
	 */
	#[Hook( name : 'session.destroy.delete', priority : 5 )]
	public function remove( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= $result->data['session_id'] ?? null;
		$basename	= $result->data['basename'] ?? null;
		if ( null === $session_id || null === $basename ) { return $result; }
		
		$state		= 
		$result->data['session_state'] ?? ( $args['session_state'] ?? SessionState::None );
		
		if ( $state === SessionState::Error ) { return $result; }
		
		$this->dbh->result_exec(
			sql	: static::SQL['delete_session'],
			profile	: $this->sess_db_profile,
			params	: [ 'id' => $session_id, 'basename' => $basename ]
		);
		
		return $result;
	}
	
	/**
	 *  Finalize session ending
	 */
	#[Hook( name : 'session.destroy.finish', priority : 1 )]
	public function finish( string $event, HookResult $result, array $args ) : HookResult {
		$state		= 
		$result->data['session_state'] ?? ( $args['session_state'] ?? SessionState::None );
		
		if ( $state === SessionState::Error ) { return $result; }
		
		return $result->add_data( [
			'session_state'		=> SessionState::Destroyed,
			'session_id'		=> $result->data['session_id']
		] );
	}
}

/**
 *  @class Clear sessions of a user except current session
 */
#[HookHandler]
class SessionTerminateOther {
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	/**
	 *  @var string Current host
	 */
	private readonly string $basename;
	
	public const SQL = [
		// Load all active sessions for a user
		'select_sessions' =>
		"SELECT session_id
		 FROM sessions
		 WHERE user_id = :uid AND basename = :basename AND 
		 	( expires_at IS NULL OR expires_at > {stamp} );",
		
		// Delete a session
		'delete_session' =>
		"DELETE FROM sessions WHERE basename = :basename AND session_id {ids};",
	];
	
	public function __construct(
		private readonly Config		$config,
		private readonly Database	$dbh,
		private readonly Request	$request
	) {
		$this->sess_db_profile	= $this->config->setting( 'sess_db_profile', 'sessions' );
		$this->basename		= $this->request->host_ascii;
	}
	
	/**
	 *  Initialize session terminate
	 */
	#[Hook( name : 'session.terminate_other.init', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$user_id	= $result->data['user_id'] ?? ( $args['user_id'] ?? null );
		$session_id	= $args['session_id']	?? \session_id();
		if ( null === $user_id || !$session_id ) { return $result; }
		
		$basename	= 
		$result->data['basename'] ?? ( $args['basename'] ?? $this->basename );
		
		return $result->add_data( [
			'user_id'	=> $user_id,
			'session_id'	=> $session_id,
			'basename'	=> $basename
		]);
	}
	
	/**
	 *  Load all active sessions for user
	 */
	#[Hook( name : 'session.terminate_other.load', priority : 20 )]
	public function load( string $event, HookResult $result, array $args ) : HookResult {
		$user_id	= $result->data['user_id']	?? null;
		$basename	= $result->data['basename']	?? null;
		$session_id	= $result->data['session_id']	?? null;
		if ( null === $user_id || null === $basename ) { return $result; }

		$db		= $this->dbh->get( $this->sess_db_profile );
		$sql		= 
		\strtr( static::SQL['select_sessions'], [ 
			'{stamp}' => $this->dbh->ttl_sql( $db, 0 )
		] );
		
		$sessions	= 
		$this->dbh->result_exec(
			sql	: $sql,
			profile	: $this->sess_db_profile,
			params	: [ 
				'uid'		=> $user_id, 
				'basename'	=> $basename
			],
			rtype	: 'results'
		);
		
		$session_ids = \array_column( $sessions, 'session_id' );
		if ( null !== $session_id ) {
			$session_ids	= 
			\array_values( 
				\array_filter( $session_ids, fn( $sid ) => $sid !== $session_id ) 
			);
		}
		
		return $result->add_data( [
			'all_sessions' => $session_ids
		] );
	}
	
	/**
	 *  Terminate all sessions except currently active one
	 */
	#[Hook( name : 'session.terminate_other.delete', priority : 10 )]
	public function delete( string $event, HookResult $result, array $args ) : HookResult {
		$sessions	= $result->data['all_sessions'] ?? [];
		$basename	= $result->data['basename']	?? null;
		
		if ( empty( $sessions ) || null === $basename ) { return $result; }
		
		$sql		= static::SQL['delete_session'];
		$db		= $this->dbh->get( $this->sess_db_profile );
		$this->dbh->with_transaction( 
				$db, function( \PDO $dbh ) 
					use ( $sessions, $sql, $basename ) {
			
			$params	= [];
			$psql	= Database::params_in( $params, $sessions );
			$sql	= \strtr( $sql, [ '{ids}' => $psql ] );
			$stmt	= $dbh->prepare( $sql );
			
			$params[':basename'] = $basename;
			$stmt->execute( $params );
		} );
		
		return $result->add_data( [
			'term_sessions' => $sessions
		] );
	}
	
	/**
	 *  Finish exclusive session delete
	 */
	#[Hook( name : 'session.terminate_other.finish', priority : 1 )]
	public function finish( string $event, HookResult $result, array $args ) : HookResult {
		if ( empty( $result->data['user_id'] ) ) {
			return $result;
		}
		
		return $result->add_data( [
			'user_id'	=> $result->data['user_id'],
			'session_id'	=> $result->data['session_id'],
			'term_sessions'	=> $result->data['term_sessions'] ?? []
		] );
	}
}


/**
 *  @class Delete all sessions for user under basename
 */
#[HookHandler]
class SessionForceLogout {
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	/**
	 *  @var string Current host
	 */
	private readonly string $basename;
	
	public const SQL = [
		// Load all sessions for a user (active or expired)
		'select_session' =>
		"SELECT session_id FROM sessions
			WHERE basename = :basename AND user_id = :uid;",
		
		// Delete a session
		'delete_session' =>
		"DELETE FROM sessions WHERE basename = :basename AND session_id :id;",
	];
	
	public function __construct(
		private readonly	Config		$config,
		private readonly	Database	$dbh,
		private readonly	Sessions	$sessions,
		private readonly	Request		$request
	) {
		$this->sess_db_profile	= $this->config->setting( 'sess_db_profile', 'sessions' );
		$this->basename		= $this->request->host_ascii;
	}
	
	/**
	 *  Initialize force logout
	 */
	#[Hook( name : 'session.force_logout.init', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$user_id	= $args['user_id'] ?? null;
		
		// No user to logout?
		if ( !$user_id ) { return $result; }
		
		$basename	= 
		$result->data['basename'] ?? ( $args['basename'] ?? $this->basename );
		return $result->add_data( [ 'user_id' => $user_id, 'basename' => $basename ] );
	}
	
	/**
	 *  Load active sessions for this user
	 */
	#[Hook( name : 'session.force_logout.load', priority : 30 )]
	public function load( string $event, HookResult $result, array $args ) : HookResult {
		$user_id	= $result->data['user_id'] ?? null;
		if( !$user_id ) { return $result; }
		
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		if ( null === $basename ) { return $result; }
		
		$sessions	= 
		$this->dbh->result_exec(
			sql	: static::SQL['select_session'],
			profile	: $this->sess_db_profile,
			params	: [ 'basename' => $basename, 'uid' => $user_id ],
			rtype	: 'results'
		);
		
		$session_ids	= \array_column( $sessions, 'session_id' );
		
		return $result->add_data( [
			'sessions' => $session_ids
		] );
	}
	
	/**
	 *  Remove all active sessions
	 */
	#[Hook( name : 'session.force_logout.delete', priority : 20 )]
	public function logout( string $event, HookResult $result, array $args ) : HookResult {
		$user_id	= $result->data['user_id'] ?? null;
		if( !$user_id ) { return $result; }
		
		$basename	= $result->data['basename'] ?? ( $args['basename'] ?? null );
		$sessions	= $result->data['sessions'] ?? [];
		if ( null === $basename || empty( $sessions ) ) { return $result; }
		
		$terminated	= [];
		$sql		= static::SQL['delete_session'];

		$db		= $this->dbh->get( $this->sess_db_profile );
		$this->dbh->with_transaction( 
				$db, function( \PDO $dbh ) 
					use ( $sessions, $sql, $basename, &$terminated ) {
			
			$stmt	= $dbh->prepare( $sql );
			foreach ( $sessions as $id ) {
				if ( $stmt->execute( [ 'basename' => $basename, 'id' => $id ] ) ) {
					$terminated[] = $id;
				}
			}
		} );
		
		return $result->add_data( [ 'term_sessions' => $terminated ] );
	}
	
	/**
	 *  Delete session
	 */
	#[Hook( name : 'session.force_logout.destroy_php', priority : 10 )]
	public function destroy_php( string $event, HookResult $result, array $args ) : HookResult {
		$session_id	= \session_id() ?: '';
		// Destroy PHP session entirely
		if ( \session_status() === \PHP_SESSION_ACTIVE ) {
			\session_unset();
			\session_destroy();
			\session_write_close();
		}
		
		return $result->with_data( [
			'session_state'		=> SessionState::Destroyed,
			'session_invalid'	=> true,
			'session_old_id'	=> $session_id
		] );
	}
	
	/**
	 *  Finish logout
	 */
	#[Hook( name : 'session.force_logout.finish', priority : 1 )]
	public function finish( string $event, HookResult $result, array $args ) : HookResult {
		return $result->add_data( [
			'user_id'		=> $result->data['user_id']		?? null,
			'term_sessions'		=> $result->data['term_sessions']	?? [],
			'forced'		=> true
		] );
	}
}


/**
 *  @class Bind selected user to a session ( plugin use )
 */
#[HookHandler]
class SessionBindUser {
	
	/**
	 *  @var string Session database name
	 */
	private readonly string $sess_db_profile;
	
	public const SQL = [
		
		// Check if session exists
		'select_session' =>
		"SELECT 1 FROM sessions WHERE session_id = :sid;",
		
		// Bind user to session
		'update_session' =>
		"UPDATE sessions
		 SET user_id = :uid,
			 updated_at = CURRENT_TIMESTAMP
		 WHERE session_id = :sid;",
	];
	
	/**
	 *  @example 
	 *  After login
	 *  $registry->run( 'session.bind_user', true, [
	 *  	'user_id' => $user_id
	 *  ] );
	 */
	public function __construct(
		private readonly	Config		$config,
		private readonly	Database	$dbh
	) {
		$this->sess_db_profile = $this->config->setting( 'sess_db_profile', 'sessions' );
	}
	
	/**
	 *  Initialize user binding
	 */
	#[Hook( name : 'session.bind_user.init', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$user_id	= $args['user_id']	?? null;
		$session_id	= $args['session_id']	?? \session_id();
		
		if ( !$user_id ) { return $result->add_data( [ 'session_state'		=> SessionState::NoUser ] ); }
		if ( !$session_id ) { return $result->add_data( [ 'session_state'	=> SessionState::NoSession ] ); }
		
		return $result->add_data( [
			'user_id'	=> $user_id,
			'session_id'	=> $session_id,
			'session_state'	=> SessionState::Ready
		] );
	}
	
	#[Hook( name : 'session.bind_user.validate', priority : 10 )]
	public function validate( string $event, HookResult $result, array $args ) : HookResult {
		$state		= 
		$result->data['session_state'] ?? ( $args['session_state'] ?? SessionState::None );
		
		if ( !$state->go() ) { return $result; }
		
		$session_id	= $result->data['session_id'] ?? null;
		if ( !$session_id ) { 
			return $result->add_data( [ 'session_state' => SessionState::NoSession ] ); 
		}
		
		$exists		= 
		$this->dbh->result_exec(
			sql	: static::SQL['select_session'],
			profile	: $this->sess_db_profile,
			params	: [ 'sid' => $session_id ],
			rtype	: 'column'
		);
		
		if ( !$exists ) { 
			return $result->add_data( [ 'session_state' => SessionState::NoSession ] ); 
		}
		return $result;
	}
	
	
	#[Hook( name : 'session.bind_user.update', priority : 5 )]
	public function update( string $event, HookResult $result, array $args ) : HookResult {
		$state		= 
		$result->data['session_state'] ?? ( $args['session_state'] ?? SessionState::None );
		
		if ( !$state->go() ) { return $result; }
		
		$this->dbh->result_exec(
			sql	: static::SQL['update_session'],
			profile	: $this->sess_db_profile,
			params	: [
				'uid'	=> $result->data['user_id'],
				'sid'	=> $result->data['session_id']
			]
		);
		
		return $result;
	}
	
	#[Hook( name : 'session.bind_user.finish', priority : 1 )]
	public function finish( string $event, HookResult $result, array $args ) : HookResult {
		$state		= 
		$result->data['session_state'] ?? ( $args['session_state'] ?? SessionState::None );
		
		if ( !$state->go() ) { return $result; }
		
		return $result->add_data( [
			'bound'		=> true,
			'user_id'	=> $result->data['user_id'],
			'session_id'	=> $result->data['session_id']
		] );
	}
}


/**
 *  @class Build base request information from raw server data
 */
#[HookHandler]
class RequestPhase {
	
	private array $asset_dirs	= [];
	private array $data_dirs	= [];
	
	public function __construct( private readonly Config $config ) {}
	
	/**
	 *  Guess if current request is secure
	 *  
	 *  @return bool
	 */
	private function is_tls( array $server ) : bool {
		return match( true ) {
			// Secure header
			( 
				!empty( $server['HTTPS'] )			&& 
				0 !== \strcasecmp( $server['HTTPS'], 'off' ) 
			),
			
			// Proxy/forwarded headers
			( 
				!empty( $server['HTTP_X_FORWARDED_PROTO'] )	&& 
				0 === \strcasecmp( $server['HTTP_X_FORWARDED_PROTO'], 'https' ) 
			),
			( 
				!empty( $server['HTTP_X_FORWARDED_PROTOCOL'] )	&&
				0 === \strcasecmp( $server['HTTP_X_FORWARDED_PROTOCOL'], 'https' ) 
			),
			( 
				!empty( $server['HTTP_X_FORWARDED_SSL'] )	&& 
				0 === \strcasecmp( $server['HTTP_X_FORWARDED_SSL'], 'on' ) 
			),
			( 
				!empty( $server['HTTP_X_URL_SCHEME'] )		&& 
				0 === \strcasecmp( $server['HTTP_X_URL_SCHEME'], 'https' ) 
			),
			
			// Fallback
			( 
				!empty( $server['SERVER_PORT'] )		&& 
				443 === ( int ) $server['SERVER_PORT']
			)	=> true,
			
			default	=> false
		};
	}
	
	/**
	 *  Forwarded HTTP header chain from load balancer
	 *  
	 *  @return array
	 */
	private function canonical_forwarded( string $raw ) : array {
		if ( empty( $raw ) ) { return []; }
		
		// Split by comma: each element is a proxy hop
		$hops	= Util::trimmed_list( $raw, false, ',' );
			
		// Gather forwarded values
		foreach ( $hops as $hop ) {
			$entry	= [];
			$pairs	= Util::trimmed_list( $hop, true, ';' );
			
			foreach ( $pairs as $pair ) {
				[ $key, $val ]	= 
				\array_map( 
					fn( $v ) => Sanitize::filter( $v ), 
					explode( '=', $pair, 2 ) + ['', ''] 
				);
				
				if ( '' === $key || '' === $val ) { continue; }
				
				$val	= \trim( $val, "\"" ); // remove optional quotes
				
				// Fresh value?
				if ( !isset( $entry[$key] ) ) {
					$entry[$key] = $val;
				
				// Existing array? Append
				} elseif ( \is_array( $entry[$key] ) ) {
					$entry[$key][] = $val;
					
					// Multiple values? 
					// Convert to array and then append new
				} else {
					$tmp		= $entry[$key];
					$entry[$key]	= [];
					$entry[$key][]	= $tmp;
					$entry[$key][]	= $val;
				}
			}
			
			if ( !empty( $entry ) ) { $parsed[] = $entry; }
		}
		
		$parsed		= \array_map( 'Util::array_normalize_keys', $parsed );
		$coarse_last	= [];
		foreach ( $parsed as $entry ) {
			foreach ( $entry as $k => $v ) {
				if ( \is_array( $v ) ) {
					if ( count( $v ) > 0 ) {
						$coarse_last[$k] = end( $v );
					}
				} else {
					$coarse_last[$k] = $v;
				}
			}
		}
		
		$coarse_first	= [];
		foreach ( $parsed as $entry ) {
			foreach ( $entry as $k => $v ) {
				if ( !isset( $coarse_first[$k] ) ) {
					$coarse_first[$k] = 
					\is_array( $v ) ? current( $v ) : $v;
				}
			}
		}
		
		return [
			'detail'	=> $parsed,
			'coarse_first'	=> $coarse_first,
			'coarse_last'	=> $coarse_last,
			'summary'	=> \array_merge_recursive( ...$parsed )
		];
	}
	
	/**
	 *  Store special folders
	 */
	#[Hook( name : 'register_directories', priority : 1 )]
	public function add_dir( string $event, HookResult $result, array $args ) : HookResult {
		if ( !empty( $args['data_dir'] ) ) {
			$dir = Text::slash_path( $args['data_dir'], true );
			if ( !\in_array( $dir, $this->data_dirs ) ) {
				$this->data_dirs[] = $dir;
			}
		}
		
		if ( !empty( $args['asset_dir'] ) ) {			
			$dir = Text::slash_path( $args['asset_dir'], true );
			if ( !\in_array( $dir, $this->asset_dirs ) ) {
				$this->asset_dirs[] = $dir;
			}
		}
		
		return $result->with_data( [
			'asset_dirs'	=> $this->asset_dirs,
			'data_dirs'	=> $this->data_dirs
		] );
	}
	
	/**
	 *  Build usable server data
	 */
	#[Hook( name : 'request.init.raw', priority : 100 )]
	public function init( string $event, HookResult $result, array $args ) : HookResult {
		$server		= $_SERVER;
		
		// Headers, HTTP_* and CONTENT_*
		$headers	= [];
		foreach ( $server as $key => $value) {
			if ( 
				!\str_starts_with( $key, 'HTTP_' )	&& 
				!\str_starts_with( $key, 'CONTENT_' )
			) { continue; }
			
			$headers[$key] = $value;
		}
		
		// Forwarded header
		$forwarded	= 
			$server['HTTP_FORWARDED']	?? 
			$server['FORWARDED']		?? 
			$server['HTTP_X_FORWARDED']	?? '';
		
		// Request method 
		$method		= \strtolower( \trim( $server['REQUEST_METHOD'] ?? '' ) );
		
		// Current URI
		$uri		= $server['REQUEST_URI'] ?? '/';

		// Current query string
		$query		= $server['QUERY_STRING'] ?? '';
		
		// Request protocol, guess '1.1'
		$protocol	= $server['SERVER_PROTOCOL'] ?? 'HTTP/1.1';
		
		// TLS detection (raw)
		$is_tls		= $this->is_tls( $server );
		
		// Current host
		$host		=
			$server['HTTP_HOST']	?? 
			$server['SERVER_NAME']	?? 
			$server['SERVER_ADDR']	?? '';
		
		// Current user
		$user		= $server['REMOTE_USER'] ?? 'system';
		
		// Store raw request data
		return $result->add_data( [
			'request_raw' => [
				'server'	=> $server,
				'headers'	=> $headers,
				'forwarded'	=> $forwarded,
				'method'	=> $method,
				'uri'		=> $uri,
				'query'		=> $query,
				'protocol'	=> $protocol,
				'is_tls'	=> $is_tls,
				'host'		=> $host,
				'user'		=> $user
			]
		] );
	}
	
	/** 
	 *  Validate current request
	 */
	#[Hook( name: 'request.init.validate', priority : 90 )]
	public function validate( string $event, HookResult $result, array $args ) : HookResult {
		$raw	= $result->data['request_raw'] ?? null;
		if ( !$raw ) { return $result; }
		
		// Unsupported method?
		$method		= \strtolower( $raw['method'] ?? '' );
		$supported	= [ 'get', 'post', 'put', 'delete', 'patch', 'options', 'head' ];
		if ( !\in_array( $method, $supported, true ) ) {
			return $result->with_data( [ 'error_code' => 405, 'request_valid' => false ] );
		}
		
		// Overly long request?
		$uri		= $raw['uri'] ?? '/';
		$max_url	= $this->config->setting( 'max_url_size', 512, 'int' );
		if ( \strlen( $uri ) > $max_url ) {
			return $result->with_data( [ 'error_code' => 414, 'request_valid' => false ] );
		}
		
		// Path traversal or malicious attempt?
		if ( null === Sanitize::uri( $uri, '/' ) ) {
			return $result->with_data( [ 'error_code' => 400, 'request_valid' => false ] );
		}
		
		// Invalid host?
		$host	= $raw['host'] ?? '';
		if ( '' === Sanitize::host( $host ) ) {
			return $result->with_data( [ 'error_code' => 400, 'request_valid' => false ] );
		}
		
		// Folder nesting limits
		$folder_limit	= $this->config->setting( 'folder_limit', 15, 'int' );
		$segments	= \array_filter( \explode( '/', \trim( $uri, '/' ) ) );
		if ( count( $segments ) > $folder_limit ) {
			return $result->with_data( [ 'error_code' => 400, 'request_valid' => false ] );
		}
		
		return $result->with_data( [ 'request_valid' => true ] );
	}
	
	/**
	 *  Parse request data into usable form
	 */
	#[Hook(	name : 'request.init.normalize', priority : 80 )]
	public function normalize( string $event, HookResult $result, array $args ) : HookResult {
		$raw	= $result->data['request_raw'] ?? [];
		if ( empty( $raw ) ) { return $result; }
		
		// App-level override of request method 
		$effective	= $method;
		if ( 'post' === $method ) {
			$override	= 
			\strtolower( \trim( 
				$raw['server']['X-HTTP-Method-Override']	?? 
				( $_POST['_method'] ?? '' )		?? '' 
			) );
			
			if ( \in_array( $override, [ 'put', 'delete', 'patch' ], true ) ) {
				$effective = $override;
			}
		}
		
		// Forwarded ( raw only )
		$forwarded_raw	= $raw['forwarded'] ?? '';
		
		// Normalize host
		$host		= Sanitize::host( $raw['host'] ?? '' );
		
		// Normalize URI
		$uri		= Sanitize::uri( $raw['uri'] ?? '' ) ?? '';
		$uri		= '/' . \ltrim( \trim( $uri ), '/' );
		
		if ( $uri !== '/') { $uri = \rtrim( $uri, '/' ); }	// Trailing slash
		
		// Normalize query + params
		$query		= Sanitize::query( false ) ?? ( $raw['query'] ?? '' );
		$params		= Sanitize::query( true, false ) ?? [];
		
		// Normalize protocol
		$protocol	= 
		match( $raw['protocol'] ?? '') {
			'HTTP/1.0'	=> '1.0',
			'HTTP/1.1'	=> '1.1',
			'HTTP/2.0'	=> '2.0',
			default		=> '1.1'
		};
		
		// Normalize TLS + scheme
		$is_tls		= ( bool ) ( $raw['is_tls'] ?? false );
		$scheme		= $is_tls ? 'https' : 'http';
		
		// Normalize origin
		$origin		= $scheme . '://' . $host;
		$port		= $raw['server']['SERVER_PORT'] ?? 0;
		if ( $port && !\in_array( ( int ) $port, [ 80,443 ], true ) ) {
			$origin .= ':' . $port;
		}
		
		// Normalize URL
		$qstring	= 
		\is_array( $params )
			? Util::array_to_query( $params )
			: ( string ) $query;
		
		$url		= $origin . $uri . ( $qstring ? "?{$qstring}" : '' );
		
		// Normalize headers
		$headers	= Text::trim_lines( $raw['headers'] ?? [], true );
		
		// Remote user
		$user		= Sanitize::normalize( $raw['user'] ?? 'system' );
		
		// Validation result
		$is_valid		= ( bool ) ( $result->data['request_valid'] ?? false );
		
		// Store normalized request data
		return $result->add_data( [
			'request_norm' => [
				'server'		=> $raw['server'],
				'request_valid'		=> $is_valid,
				'method'		=> $method,
				'effective_method'	=> $effective,
				'host'			=> $host,
				'uri'			=> $uri,
				'query'			=> $query,
				'params'		=> $params,
				'protocol'		=> $protocol,
				'is_tls'		=> $is_tls,
				'scheme'		=> $scheme,
				'origin'		=> $origin,
				'url'			=> $url,
				'headers'		=> $headers,
				'forwarded_raw'		=> $forwarded_raw,
				'user'			=> $user
			]
		] );
	}
	
	/**
	 *  Handle forwarded data
	 */
	#[Hook( name : 'request.init.forwarded', priority : 70 )]
	public function forwarded( string $event, HookResult $result, array $args ) : HookResult {
		
		$norm	= $result->data['request_norm'] ?? [];
		$raw	= $norm['forwarded_raw'] ?? '';
		$server	= $norm['server'] ?? [];
		
		// Parse forwarded for deeply nested info
		$parsed	= $this->canonical_forwarded( $raw );
		
		// Extract canonical IP
		$coarse = $parsed['coarse_last'] ?? [];
		$raw_ip	= $coarse['for'] ?? ( $server['REMOTE_ADDR'] ?? 'unknown');
		
		if ( \preg_match( '/^\[?([a-fA-F0-9:.]+)\]?(:\d+)?$/', $raw_ip, $match ) ) {
			$ip	= $match[1];
		} elseif ( 'unknown' === \strtolower( $raw_ip ) ) {
			$ip	= 'unknown';
		} else {
			$ip	= $raw_ip;
		}
		
		// Validate IP
		$ip	= \filter_var( $ip, \FILTER_VALIDATE_IP ) ?: '';
		$ip_pub = 
		\filter_var(
			$raw_ip,
			\FILTER_VALIDATE_IP,
			\FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
		) ?: '';

		return $result->add_data( [
			'request_forwarded' => [
				'detail'	=> $parsed['detail']		?? [],
				'coarse_first'	=> $parsed['coarse_first']	?? [],
				'coarse_last'	=> $parsed['coarse_last']	?? [],
				'summary'	=> $parsed['summary']		?? [],
				'canonical_ip'		=> [
					'ip'		=> $ip,
					'source'	=> $coarse ? 'forwarded' : 'remote_addr'
				],
				'ip_raw'	=> $raw_ip,
				'ip_public'	=> $ip_pub
			]
		]);
	}
	
	/**
	 *  Parse sent headers
	 */
	#[Hook( name : 'request.init.headers', priority : 50 )]
	public function headers( string $event, HookResult $result, array $args ) : HookResult {
		
		$norm = $result->data['request_norm'] ?? [];
		if ( !$norm ) { return $result; }
		
		$headers	= $norm['headers'] ?? [];
		
		// Check for current ETag in request
		$nm_raw		= \trim( $headers['HTTP_IF_NONE_MATCH'] ?? '' );
		$none_match	= $nm_raw !== '' ? $nm_raw : '';
		
		// If-Modified-Since
		$mod_raw	= $headers['HTTP_IF_MODIFIED_SINCE'] ?? null;
		$mod_since	= null;
		
		if ( $mod_raw ) {
			$ts		= @\strtotime( $mod_raw );
			$mod_since	= ( false !== $ts ) ? $ts : null;
		}
		
		// Visitor's preferred languages based on Accept-Language header
		$accept_raw	= $headers['HTTP_ACCEPT_LANGUAGE'] ?? '';
		$accept_terms	= Util::accept_sort( $accept_raw );
		
		$languages	= [];
		foreach ( $accept_terms as $term ) {
			if ( \preg_match( '/^([a-z]{2,8})(?:-([a-z0-9]{2,8}))?$/i', $term, $m ) ) {
				$languages[] = [
					'lang'		=> \strtolower( $m[1] ),
					'locale'	=> isset( $m[2] ) ? \strtoupper( $m[2] ) : ''
				];
			}
		}
		
		// Range header ( raw only )
		$range_raw	= \trim( $headers['HTTP_RANGE'] ?? '' );
		
		// Range parsing is deferred until handler knows file size
		$is_ranged	= ( '' !== $range_raw );
		
		// Store parsed header semantics
		return $result->add_data( [
			'request_headers' => [
				'none_match_raw'	=> $none_match_raw,
				'none_match'		=> $none_match,
				'modified_raw'		=> $modified_raw,
				'modified_since'	=> $modified_since,
				'accept_raw'		=> $accept_raw,
				'languages'		=> $languages,
				'range_raw'		=> $range_raw,
				'is_ranged'		=> $is_ranged
			]
		]);
	}
	
	/**
	 *  Adds context to current request (E.G. for firewall plugins)
	 *  
	 *  @example 
	 *  $flags = [ 'is_firefox' => \str_contains( $ua, 'Firefox' ) ];
	 */
	#[Hook( name : 'request.context', priority : 20 )]
	public function context( string $event, HookResult $result, array $args ) : HookResult {
		$norm		= $result->data['request_norm'] ?? [];
		$headers	= $result->data['request_headers'] ?? [];
		$forwarded	= $result->data['request_forwarded'] ?? [];
		
		// Browser User Agent
		$ua		= $norm['headers']['HTTP_USER_AGENT'] ?? '';
		
		// Locale from Accept-Language
		$locale		= $headers['languages'][0]['lang'] ?? 'en';
		
		// Device detection
		$device		= \str_contains( $ua, 'Mobile' ) ? 'mobile' : 'desktop';
		
		// There are better ways to do this, but that's best left to plugins
		$is_bot		= ( 1 === \preg_match( '/bot|crawl|spider|slurp|archive|bingpreview/i', $ua ) );
		
		$host		= $forwarded['coarse_last']['host'] ?? $norm['host'];
		
		return $result->add_data( [
			'request_context' => [
				'locale'	=> $locale,
				'device'	=> $device,
				'is_bot'	=> $is_bot,
				'host_effective'=> $host,
				'flags'		=> []
			]
		] );
	}
	
	/**
	 *  Compile request data to processed form
	 */
	#[Hook( name : 'request.finalize', priority : 1 )]
	public function finalize( string $event, HookResult $result, array $args ) : HookResult {
		$raw		= $result->data['request_raw']		?? [];
		$norm		= $result->data['request_norm']		?? [];
		$forward	= $result->data['request_forwarded']	?? [];
		$headers	= $result->data['request_headers']	?? [];
		$context	= $result->data['request_context']	?? [];

		$stamp		= date( 'c' );
		$rtime		= 
		( string ) ( $raw['server']['REQUEST_TIME'] ?? time() );
		
		$host_raw	= $norm['host'];
		$host_forwarded	= $forward['coarse_last']['host'] ?? null;
		$host_effective	= $host_forwarded ?: $host_raw;
		$host_intended	= Sanitize::host( $host_effective );
		
		$request	= 
		new Request(
			id			: $rtime . '_' . \bin2hex( \random_bytes( 32 ) ),
			timestamp		: date( 'c' ),
			
			// Method
			method			: $norm['method'],
			method_effective	: $norm['effective_method'],
			
			// Host
			host_raw		: $norm['host'],
			host_forwarde		: $host_forwarded,
			host_effective		: $host_effective,
			host_ascii		: 
			\idn_to_ascii( 
				$host_intended, 
				\IDNA_DEFAULT, 
				\INTL_IDNA_VARIANT_UTS46 
			),
			
			// URL components
			scheme			: $norm['scheme'],
			origin			: $norm['origin'],
			uri			: $norm['uri'],
			query			: $norm['query'],
			url			: $norm['url'],
			
			// Headers
			headers_raw		: $norm['headers'],
			headers_semantic	: $headers,
			
			// Forwarded
			forwarded		: $forward,
			
			// Context
			context			: $context,
			
			// Public IP
			ip			: $forward['ip_public']
		);
		
		// Global request
		Container::instance()->set( Request::class, $request );
		
		return $result->add_data( [ 'request' => $request ] );
	}
}


/**
 *  @class Static file request handling
 */
#[HookHandler]
class StaticResponseConfig {
	
	public function __construct(
		private readonly	Container	$container,
		private readonly	Config		$config,
		private readonly	Logger		$logger,
		private readonly	HookRegistry	$registry
	) {}
	
	/**
	 *  Create a file etag
	 *  
	 *  @param int		$size	File size in bytes
	 *  @param int		$mtime	Last modified date in seconds
	 *  @return string
	 */
	public function generate_etag( int $size, int $mtime ) : string {
		$raw = @\sprintf( '%x-%x', $mtime, $size ) ?: '';
		return "\"{$raw}\"";
	}
	
	/**
	 *  Static file metadata cache path
	 *  
	 *  @param string	$fpath File location on disk
	 *  @return string
	 */
	private function meta_cache_path( string $fpath ) : string {
		static $tmp;
		
		// Temporary directory within storage base
		$tmp	??= Storage::base() . "/tmp/";
		if ( !\is_dir( $tmp ) && !\mkdir( $tmp, 0777, true ) ) {
			throw new 
			\RuntimeException( "Failed to create cache directory: {$tmp}" );
		}
		
		$hash	= \hash( 'sha256', $fpath );
		return "{$tmp}/meta_{$hash}.cache.tmp";
	}
	
	/**
	 *  Get any cached metadata for a given file path
	 *  
	 *  @param string	$fpath	Location of file on disk
	 *  @return mixed
	 */
	public function get_meta_cache( string $fpath ) : array|null {
		$fcache	= $this->meta_cache_path( $fpath );
		if ( !\is_readable( $fcache ) ) { return null; }
		
		try {
			$data		= \file_get_contents( $fcache );
			if ( false === $data ) { return null; }
			
			$meta		=
			\json_decode(
				json		: $data, 
				associative	: true, 
				depth		: 2, 
				flags		: 
					\JSON_INVALID_UTF8_IGNORE	| 
					\JSON_THROW_ON_ERROR
			);
			
			if ( !\is_array( $meta ) ) { return null; }
			
			if ( !isset( $meta['mtime'], $meta['content_length'] ) ) {
				return null;
			}
			
			$curr_mtime	= Storage::file_time( $fpath );
			$curr_size	= Storage::file_size( $fpath );
			
		} catch ( \Throwable $e ) {
			$this->logger->error( "Meta cache error: {$e->getMessage()}" );
			return null;
		}
		
		if (
			$meta['mtime']		=== $curr_mtime && 
			$meta['content_length']	=== $curr_size
		) {
			return $meta;
		}
		return null;
	}
	
	/**
	 *  Cache static file metadata
	 *  
	 *  @param string	$fpath	Location on disk
	 *  @param array	$meta	File metadata
	 */
	public function save_meta_cache( string $fpath, array $meta ) : void {
		$fcache	= $this->meta_cache_path( $fpath );
		$tmp	= $fcache . '.' . \bin2hex( \random_bytes( 4 ) );
		
		try {
			$data	= 
			\json_encode( 
				value	: $meta,
				flags	: 
					\JSON_UNESCAPED_SLASHES | 
					\JSON_UNESCAPED_UNICODE | 
					\JSON_THROW_ON_ERROR 
			);
			
			// TODO: Move to storage_* functions
			if ( false === \file_put_contents( $tmp, $data, \LOCK_EX ) ) {
				throw new 
				\RuntimeException( "Failed to write temp cache file" );
			}
			
			if ( !\rename( $tmp, $fcache ) ) {
				throw new 
				\RuntimeException( "Failed to replace cache file" );
			}
		} catch ( \Throwable $e ) {
			$this->logger->error( "Meta cache error: {$e->getMessage()}" );
		}
	}
	
	/**
	 *  Validate and process requested ranges for a given file size
	 *  
	 *  @param int		$fsize	Requested file size in bytes
	 *  @param string	$range	Raw range header
	 *  @return array
	 */
	public function range_header( int $fsize, string $range ) : array {
		if ( empty( $range ) ) { return []; }
		
		$ranges	= [];
		if ( !\preg_match( '/^bytes=/', $range ) ) { return $ranges; }
		
		[ $prefix, $value ] = 
		\array_map( 'trim', \explode( '=', $range, 2 ) + [ '', '' ] );
		
		foreach ( \explode( ',', $value ) as $segment ) {
			$segment = trim( $segment );
			if ( empty( $segment ) ) { continue; }
			
			[ $start, $end ] = 
			\array_map( 'trim', \explode( '-', $segment, 2 ) + [ '', '' ] );
			
			// Handle open-ended ranges
			if ( $start === '' && \ctype_digit( $end ) ) {
				$suffix	= min( $fsize, ( int ) $end );
				$start	= $fsize - $suffix;
				$end	= $fsize - 1;
			} else {
				$start	= $start === '' ? 0 : $start;
				$end	= $end === '' ? $fsize - 1 : $end;
			}
			
			if ( 
				!\ctype_digit( ( string ) $start ) || 
				!\ctype_digit( ( string ) $end ) 
			) { continue; }
			
			$start		= ( int ) $start;
			$end		= ( int ) $end;
			
			// Validate and normalize
			if ( $start > $end || $start >= $fsize ) { continue; }
			
			$end		= \min( $end, $fsize - 1 );
			$ranges[]	= [ $start, $end ];
		}
		
		return Util::merge_ranges( $ranges );
	}
	
	/**
	 *  Check sent etag data against current file information for staleness
	 *  
	 *  @param string	$etag		Current file etag
	 *  @param int		$mtime		File last modified time in seconds
	 *  @param string	$client_etag	Client sent etag(s)
	 *  @param int		$client_mtime	File last modified time sent by client
	 *  @return bool
	 */
	public function check_not_modified(
		string		$etag,
		int		$mtime,
		?string		$client_etag	= null,
		?int		$client_mtime	= null
	) : bool {
		$etag		= \trim( $etag, " \t\n\r\0\x0B\"'" );
		$etag_clean	= \trim( \ltrim( $etag, 'W/' ), "\"" );
		
		if ( null !== $client_etag && '' !== $client_etag ) {
			$tags	= 
			\array_map(
				static function ( $tag ) {
					$tag	= \trim( $tag, " \t\n\r\0\x0B\"'" );
					if ( \str_starts_with( $tag, 'W/' ) ) {
						$tag = \substr( $tag, 2 );
					}
					return $tag;
				}, 
				\explode( ',', $client_etag ) 
			);
			
			if ( 1 === count( $tags ) && '*' === $tags[0] ) {
				return true;
			}
			
			if ( \in_array( $etag_clean, $tags, true ) ) {
				return true;
			}
			
			// Didn't match If-None-Match
			return false;
		}
		
		// Try If-Modified-Since
		if ( null !== $client_mtime && $client_mtime > 0 ) {
			if ( $mtime <= $client_mtime ) {
				return true;
			}
		}
		return false;
	}
	
	/**
	 *  Try to resolve static file
	 */
	#[Hook( name : 'request.static.probe', priority : 100 )]
	public function probe( string $event, HookResult $result, array $args ) : HookResult {
		$norm = $result->data['request_norm'] ?? [];
		if ( !$norm ) { return $result; }
		
		if ( !$norm['request_valid'] ) { return $result; }
		
		$uri		= \ltrim( $norm['uri'], '/' );
		if ( '' === $uri ) { return $result; }
		
		$method		= $norm['effective_method'] ?? $norm['method'];
		
		// Only GET and HEAD should serve static files
		if ( !\in_array( $method, [ 'get','head' ], true ) ) { return $result; }
		
		// Range allowed?
		// TODO: Make this config based
		$range_allowed = true;
		
		return $result->add_data( [
			'request_static'	=> [
				'method'		=> $method,
				'uri'			=> $safe_uri,
				'path_hint'		=> $safe_uri,
				'is_range_allowed'	=> $range_allowed,
				'is_candidate'		=> true
			]
		] );
	}
	
	/**
	 *  Check for file on disk
	 */
	#[Hook( name : 'request.static.resolve', priority : 90 )]
	public function resolve( string $event, HookResult $result, array $args ) : HookResult {
		$probe = $result->data['request_static'] ?? null;
		if ( !$probe ) { return $result; }
		
		if ( !$probe['is_candidate'] ) { return $result; }
		
		$path		= $probe['path_hint'];
		
		// Try core static file directory first
		$base		= Text::slash_path( Environment::asset_dir(), true );
		$fpath		= $base . $path;
		
		if ( \file_exists( $fpath ) ) {
			$fpath	= @\realpath( $fpath ) ?: $fpath;
			if ( !@\is_file( $fpath ) ) {
				throw new 
				\RuntimeException( "Unable to resolve file" );
			}
			return $result->add_data( [ 'static_resolved' => $fpath ] );
		}
		
		// Configured static file directory
		$config		= $this->config->setting( 'file_dir', Storage::base() );
		$fpath		= $config . $path;
		if ( \file_exists( $fpath ) ) {
			return $result->add_data( [ 'static_resolved' => $fpath ] );
		}
		
		// Try asset directories
		$asset_dirs	= $result->data['asset_dirs'] ?? [];
		foreach ( $asset_dirs as $dir ) {
			$fpath = $dir . $path;
			
			// If found, send path
			if ( \file_exists( $fpath ) ) {
				return $result->add_data( [ 'static_resolved' => $fpath ] );
			}
		}
		
		return $result; // Not found
	}
	
	/**
	 *  TODO: Permissions checks
	 */
	#[Hook( name : 'request.authorize', priority : 80 )]
	public function authorize( string $event, HookResult $result, array $args ) : HookResult {
		
		$probe = $result->data['request_static'] ?? null;
		if ( !$probe ) { return $result; }
		// TODO: Private path magic E.G. session checking via plugins etc...
		/*
			$session = $result->data['session'] ?? null;
			if ( !$session || !$session['user_id'] ) {
				return $result->add_data([
					'static_ready' => [
						'deny' => true,
						'reason' => 'unauthorized'
					]
				] );
			}
		*/
		return $result;
	}
	
	/**
	 *  Generate static file metadata
	 */
	#[Hook( name : 'request.static.meta', priority : 70 )]
	public function metadata( string $event, HookResult $result, array $args ) : HookResult {
		$probe = $result->data['request_static'] ?? null;
		if ( !$probe ) { return $result; }
		
		$path = $result->data['static_resolved'] ?? null;
		if ( !$path ) { return $result; }
		
		$is_cached	= $this->config->setting( 'cache_file_meta', true );
		
		// File cache?
		if ( $is_cached && \is_array( $fcache = $this->get_meta_cache( $path ) ) ) {
			$meta = $fcache;
		} else {
			$fsize	= Storage::file_size( $path );
			$mtime	= Storage::file_time( $path );
			$mime	= Storage::file_mime( $path );
			
			$etag	= $this->generate_etag( $fsize, $mtime );
			$lmod	= \gmdate( 'D, d M Y H:i:s', $mtime ) . ' GMT';
			
			$meta	= [
				'etag'			=> $etag,
				'last_modified'		=> $lmod,
				'content_type'		=> $mime,
				'content_length'	=> $fsize,
				'mtime'			=> $mtime
			];
		}
		
		if ( $is_cached ) {
			$this->save_meta_cache( $path, $meta );
		}
		
		return $result->add_data( [ 'static_meta' => $meta ] );
	}
	
	/**
	 *  TODO: Cached static web
	 */
	#[Hook( name : 'request.static.cache', priority : 60 )]
	public function cache( string $event, HookResult $result, array $args ) : HookResult {
		$probe		= $result->data['request_static'] ?? null;
		if ( !$probe ) { return $result; }
		
		$path		= $result->data['static_resolved'] ?? null;
		if ( !$path ) { return $result; }
		
		$meta		= $probe['static_meta'];
		
		// Force no caching for web content
		// TODO: Make this runtime editable via hooks/plugins
		$webdir		= $this->config->setting( 'webcache', 'webcache' );
		$asset_dir	= Environment::asset_dir();
		if ( \str_starts_with( $path, $asset_dir . $webdir ) ) { 
			$meta['etag']		= 'W/' . $meta['etag'];
			$meta['cache_control']	= 'no-store';
		}
		
		return $result->add_data( [
			'request_static' => [
				'is_static'	=> true,
				'static_meta'	=> $meta
			]
		]);
	}
	
	/**
	 *  Intercept on not-modified
	 */
	#[Hook( name : 'request.static.not_modified', priority : 50 )]
	public function not_modified( string $event, HookResult $result, array $args ) : HookResult {
		$meta		= $result->data['static_meta']		?? null;
		if ( !$meta ) { return $result; }
		
		$headers	= $result->data['request_headers']	?? [];
		
		$client_etag	= $headers['none_match']		?? null;
		$client_mtime	= $headers['modified_since']		?? null;
		
		$etag  = $meta['etag'];
		$mtime = $meta['mtime'];
		
		if ( $this->check_not_modified( $etag, $mtime, $client_etag, $client_mtime ) ) {
			return $result->add_data( [ 'static_ready' => [
				'status'	=> 304,
				'path'		=> null,
				'meta'		=> $meta,
				'ranges'	=> null,
				'download'	=> false
			] ] );
		}
		
		return $result;
	}
	
	/**
	 *  Ranged request
	 */
	#[Hook( name : 'request.static.range', priority : 40 )]
	public function range( string $event, HookResult $result, array $args ) : HookResult {
		$probe		= $result->data['request_static']	?? null;
		if ( !$probe ) { return $result; }
		if ( !$probe['is_range_allowed'] ) { return $result; }
		
		// Check for not-modified
		$ready = $result->data['static_ready']			?? null;
		if ( $ready && 305 === $ready['status'] ) { return $result; }
		
		$path		= $result->data['static_resolved']	?? null;
		if ( !$path ) { return $result; }
		
		$headers	= $result->data['request_headers']	?? [];
		$meta		= $probe['static_meta'] ?? [];
		$range_raw	= $headers['range_raw'] ?? null;
		
		if ( !$range_raw ) {
			return $result->add_data( [ 'static_ranges' => null ] );
		}
		
		$ranges		= $this->range_header( ( int ) $meta['content_length'], $range_raw );
		$is_ranged	= $headers['is_ranged'] ?? false;
		
		// Ranged request, but invalid ranges?
		if ( $is_ranged && empty( $range ) ) {
			return $result->add_data( [
				'static_ready' => [
					'status'	=> 416,
					
					// TODO: Get this to do something useful
					'error'		=> 'invalid_range',
					
					'meta'		=> $meta,
					'path'		=> $path,
					'ranges'	=> null,
					'download'	=> false
			] ] );
		}
		
		return $result->add_data( [ 'static_ranges' => $ranges ] );
	}
	
	/**
	 *  File-specific headers
	 */
	#[Hook( name : 'request.static.headers', priority : 30 )]
	public function headers( string $event, HookResult $result, array $args ) : HookResult {
		$probe		= $result->data['request_static']	?? null;
		if ( !$probe ) { return $result; }
		
		$meta		= $result->data['static_meta']		?? null;
		if ( !$meta ) { return $result; }
		
		$headers	= [
			"ETag"		=> "{$meta['etag']}",
			"Last-Modified"	=> $meta['last_modified']
		];
		
		$headers["Content-Length"]	= $meta['content_length'];
		$headers["Content-Type"]	= $meta['content_type'];
		
		$result->add_data( [ 'static_headers' => $headers ] );
	}
	
	/**
	 *  Combine parameters from Request to appropriate Response
	 */
	#[Hook( name : 'request.static.serve', priority : 20 )]
	public function serve( string $event, HookResult $result, array $args ) : HookResult {
		$path		= $result->data['static_resolved']	?? null;
		$meta		= $result->data['static_meta']		?? null;
		
		if ( !$path || !$meta ) { return $result; }
		$headers	= $result->data['request_headers']	?? [];
		
		$client_etag 	= $headers['none_match_raw']		?? null;
		$client_mtime	= $headers['modified_since']		?? null;
		
		return $result->add_data( [
			'static_ready' => [
				'path'		=> $path,
				'meta'		=> $meta,
				'ranges'	=> $result->data['static_ranges'] ?? null,
				'client_etag'	=> $client_etag,
				'client_mtime'	=> $client_mtime,
				'download'	=> false
			]
		] );
	}
	
	/**
	 *  Finish and serve static content, if found
	 */
	#[Hook( name : 'request.static.finalize', priority : 1 )]
	public function finalize( string $event, HookResult $result, array $args ) : HookResult {
		$ready = $result->data['static_ready'] ?? null;
		if ( !$data ) { return $result; }
		
		$path	= $ready['path'] ?? null;
		if ( !$path ) { return $result; }
		
		$request		= $result->data['request'] ?? null;
		if ( !$request instanceof Request ) { return $result; }
		
		$response		= 
		new FileResponse( 
			config		: $this->config, 
			request		: $request, 
			logger		: $this->logger,
			code		: $ready['status'],
			headers		: $ready['headers']	?? []
		);
		
		if ( 304 === $ready['status'] || 416 === $ready['status'] ) {
			$response->send_finish();
			return $result;
		}
		
		$response->stream_file(
			path		: $path,
			meta		: $ready['meta']	?? [],
			download	: $ready['download']	?? false,
			ranges		: $ready['ranges']	?? null
		);
		
		return $result; // This wouldn't execute
	}
}


/**
 *  @class Handle page output generation
 */
#[HookHandler]
class ResponseConfig {

	public function __construct( 
		private readonly Config $config, 
		private readonly Logger $logger 
	) {}
	
	/**
	 *  XML-RPC response-specific header list
	 *  
	 *  @param string	$origin		Request origin realm
	 *  @return array
	 */
	private function xmlrpc_headers( string $origin = null ) : array {
		return [
			'Access-Control-Allow-Origin'		=> $origin,
			'Access-Control-Allow-Methods'		=> 'POST',
			'Access-Control-Allow-Headers'		=> 
			'Content-Type, Authorization, X-Requested-With',
			
			'Access-Control-Allow-Credentials'	=> 'true',
			'Content-Security-Policy'		=> 
			"default-src 'self'; frame-ancestors 'none';",
			
			'X-Frame-Options'			=> 'DENY',
			'X-Content-Type-Options'		=> 'nosniff',
			'Referrer-Policy'			=> 'same-origin',
			'Strict-Transport-Security'		=> 
			'max-age=31536000; includeSubDomains; preload'
		];
	}
	
	/** 
	 *  Security policy term separator filter
	 *  
	 *  @param string	$frag		Fragment separator
	 *  @return string
	 */
	private function security_policy_sep( string $frag = '' ) : string {
		return empty( $frag ) 
			? '' 
			: ( \in_array( \trim( $frag ) , [ '', ',', ':', ';', '=' ] ) 
				? $frag
				: ''
			);
	}
	
	/**
	 *  Security policy header value formatter
	 *  
	 *  @param array	$policy		Security policy items
	 *  @return string
	 */
	private function security_policy_items( array $policy ) : string {
		$separator	= $policy['separator']	?? ', ';
		$joiner		= $policy['joiner']	?? '=';
		$items		= $policy['items']	?? [];
		$policy		= '';
		
		$separator	= $this->security_policy_sep( $separator );
		$joiner		= $this->security_policy_sep( $joiner );
		foreach( $items as $key => $value ) {
			$key	= Sanitize::bland( $key, true );
			$value	= Sanitize::bland( $value );
			$policy	.= "{$key}{$joiner}{$value}{$separator}";
		}
		
		return \trim( $policy, $separator );
	}
	
	/**
	 *  Security policy term formatter
	 *  
	 *  @param array	$items		Line-by-line items
	 *  @return string
	 */
	private function security_policy_terms( array $items, string $separator = '' ) : string {
		$policy		= '';
		$separator	= $this->security_policy_sep( $separator );
			
		foreach ( $items as $item ) {
			$item	= Sanitize::bland( $item );
			$policy .= "{$item}{$separator}";
		}
	
		return \trim( $policy, $separator );
	}
	
	/**
	 *  Page security configuration parser
	 *  
	 *  @param string	$term		Poliey key search
	 *  @param array	$policy		Full security headers to search
	 *  @return string
	 */
	private function security_policy( string $term, array $policy ) : string {
		if ( empty( $policy ) ) { return ''; }
		$term	= \strtolower( $term );
		
		return match( $term ) {
			'permissions', 'permissions-policy'
				=> $this->security_policy_items( $policy['Permissions-Policy'] ?? [] ),
			
			'content', 'content-security-policy'
				=> $this->security_policy_items( $policy['Content-Security-Policy'] ?? [] ),
			
			'referer', 'referrer', 'referer-policy'
				=> $this->security_policy_terms( $policy['Referrer-Policy'] ?? [], ',' ),
			
			'transport', 'strict-transport-security', 'transport-security'
				=> $this->security_policy_terms( $policy['Strict-Transport-Security'] ?? [], '; ' ),
			
			'xss', 'x-xss', 'x-xss-protection'
				=> $this->security_policy_terms( $policy['X-XSS-Protection'] ?? [], '; ' ),
			
			'content-type', 'x-content-type-options'
				=> $this->security_policy_terms( $policy['X-Content-Type-Options'] ?? [] ),
	
			'frames', 'x-frame', 'x-frame-options', 
				=> $this->security_policy_terms( $policy['X-Frame-Options'] ?? [] ),
				
			default	=> ''
		};
	}
	
	private function intercept_error( HookResult $result ) : HookResult {
		$request	= $result->data['request'];
		$status		= $result->data['error_code'];
		$content	= $result->data['error_html'] ?? null;
		
		// Start with preamble headers
		$headers	= $result->data['preamble_headers'] ?? [];
		
		// Override common page headers with more restrictive defaults
		$headers	= 
		\array_merge( $headers, [
				'X-Frame-Options'		=> 'SAMEORIGIN',
				'X-Content-Type-Options'	=> 'nosniff',
				'Referrer-Policy'		=> 'strict-origin-when-cross-origin',
				'X-XSS-Protection'		=> '1; mode=block',
				
				'Content-Security-Policy'	=> 
				"default-src 'none';img-src 'self';base-uri 'self';style-src 'self';script-src 'self';" . 
				"font-src 'self';form-action 'self';frame-ancestors 'self' ;frame-src 'self';media-src 'self';" . 
				"connect-src 'self';worker-src 'self';child-src 'self';require-trusted-types-for 'script'",
				
				'Permissions-Policy'		=> 
				'accelerometer=(none), camera=(none), fullscreen=(self), geolocation=(none), ' . 
				'gyroscope=(none), interest-cohort=(), payment=(none), usb=(none), ' . 
				'microphone=(none), magnetometer=(none)'
		] );
		
		// Merge any error-specific headers
		$headers	=  \array_merge(  $headers, $result->data['error_headers'] ?? [] );
		
		// Gzip flag ( finalize will apply )
		$use_gzip	= \extension_loaded( 'zlib' ) && ( 304 != $status && 400 != status );
		
		return $result->add_data( [
			'response_ready'	=> [
				'status'	=> $status,
				'headers'	=> $headers,
				'body'		=> ( 400 != $status ) ? $content : null,
				'gzip'		=> $use_gzip,
				'source'	=> 'error'
			]
		] );
	}
	
	/**
	 *  Page security policy shared header builder
	 */
	#[Hook( name : 'response.preamble', priority : 100 )]
	public function preamble( string $event, HookResult $result, array $args ) : HookResult {
		
		// Load Content Security Policy config
		$policy	= $this->config->setting( 'headers', [], 'json' );
		
		if ( empty( $policy ) ) { // No policies?
			return $result->add_data( [ 'preamble_headers' => [] ] );
		}
		
		// Include content security policy, if true
		$send_csp	= $result->data['send_csp'] ?? ( $args['send_csp'] ?? true );
		// Include content mime type, if true
		$send_type	= $result->data['send_type'] ?? ( $args['send_type'] ?? true );
		
		$headers	= [];
		
		// Core policies
		if ( $send_csp ) {
			if ( !empty( $header = $this->security_policy( 'content', $policy ) ) ) {
				$headers['Content-Security-Policy']	= $header;
			}
		}
		
		// Send Content-Type?
		if ( $send_type ) {
			if ( !empty( $header = $this->security_policy( 'content-type', $policy ) ) ) {
				$headers['X-Content-Type-Options']	= $header;
			}
		}
		
		// Other policies
		$map = [
			'permissions'	=> 'Permissions-Policy',
			'transport'	=> 'Strict-Transport-Security',
			'frames'	=> 'X-Frame-Options',
			'xss'		=> 'X-XSS-Protection',
			'referer'	=> 'Referrer-Policy'
		];
		
		foreach ( $map as $term => $name ) {
			if ( !empty( $value = $this->security_policy( $term, $policy ) ) ) {
				$headers[$name] = $value;
			}
		}
		
		return $result->add_data( [
			'preamble_headers'	=> $headers,
			'send_type'		=> $send_type
		] );
	}
	
	/**
	 *  OPTIONS header response hook
	 */
	#[Hook( name : 'response.options', priority : 80 )]
	public function options( string $event, HookResult $result, array $args ) : HookResult {
		$request	= $result->data['request']	?? null;
		
		if ( !$request ) { return $result; }
		
		// Only handle OPTIONS requests
		if ( 0 !== \strcasecmp( $request->method, 'options' ) ) { 
			return $result; 
		}
		
		// Merge preamble headers if present
		$headers	= $result->data['preamble_headers'] ?? [];
		
		// Merge any additional headers passed in
		$headers	= \array_merge( $headers, $args['headers'] ?? [] );
		
		// TODO: Log OPTIONS requests
		// Build response_ready (no body)
		return $result->add_data( [
			'response_ready' => [
				'status'	=> 204,
				'headers'	=> $headers,
				'body'		=> '',
				'source'	=> 'options'
			]
		] );
	}
	
	/**
	 *  Accumulate headers, content, and prepare for output
	 */
	#[Hook( name : 'response.page', priority : 30 )]
	public function page( string $event, HookResult $result, array $args ) : HookResult {
		$request	= $result->data['request'] ?? null;
		if ( !$request instanceof Request ) { return $result; }
		
		if ( isset( $result->data['error_code'] ) ) {
			return $this->intercept_error( $result );
		}
		
		// Prepare from hook data or on-demand args
		$status		= $result->data['response_status']	?? ( $args['status']	?? 200 );
		$content	= $result->data['response_content']	?? ( $args['content']	?? null );
		$is_cached	= $result->data['response_is_cached']	?? ( $args['is_cached']	?? false );
		
		$is_feed 	= $result->data['response_is_feed']	?? ( $args['is_feed']	?? false );
		$is_xmlrpc	= $result->data['response_is_xmlrpc']	?? ( $args['is_xmlrpc']	?? false );
		
		// Basic flags
		$is_error	= ( $status >= 400 );
		$is_json	= \is_array( $content ) || \is_object( $content );
		$is_html	= 
		( ( $status >= 200 && $status < 204 && $status !== 400 ) &&
			!$is_feed 			&& 
			!$is_xmlrpc			&&
			\is_string( $content )		&&
			\preg_match( 
				'/<[^>]+>/', 
				( string ) $content
			)
		);
		
		$has_body	= ( $content !== null) || $is_html;
		
		// Start with preamble headers
		$headers	= $result->data['preamble_headers'] ?? [];
		
		// Error page logic
		if ( $is_error && !$has_body ) {
			$headers['Content-Security-Policy'] = "default-src 'self'";
		} elseif ( $is_feed || $is_xmlrpc ) {
			$headers['Content-Disposition'] = 'inline';
			$headers = 
			\array_merge( $headers, $this->xmlrpc_headers( $request->origin ) );
		}
		
		$send_type	= $result->data['send_type'] ?? $args['send_type'] ?? true;
		if ( $send_type ) {
			// Content type
			$headers['Content-Type'] = match( true ) {
				$is_json			=> 'application/json; charset=UTF-8',
				( $is_feed || $is_xmlrpc )	=> 'application/xml; charset=UTF-8',
				$is_html			=> 'text/html; charset=UTF-8',
				default				=> 'text/plain; charset=UTF-8'
			};
		}
		
		/// Finish and return here, if there's no body
		if ( !$has_body || ( 204 === $status || 304 === $status || 400 === $status ) ) {
			return $result->add_data( [
				'response_ready'	=> [
					'status'	=> $status,
					'headers'	=> $headers,
					'is_error'	=> $is_error,
					'is_html'	=> $is_html,
					'is_cached'	=> $is_cached,
					'has_body'	=> $has_body,
					'use_gzip'	=> false,
					'body'		=> null,
					'source'	=> 'page'
				]
			] );
		}
		
		// Build body
		$body		= 
		$has_body 
			?  match( true ) {
				$is_json	=> Util::json_uencode( $body ?? '' ),
				default		=> $body
			}
			: '';
		
		return $result->add_data( [
			'response_ready'	=> [
				'status'	=> $status,
				'headers'	=> $headers,
				'is_error'	=> $is_error,
				'is_html'	=> $is_html,
				'is_cached'	=> $is_cached,
				'has_body'	=> $has_body,
				'body'		=> $body,
				'source'	=> 
				$is_feed 
					? 'feed'
					: ( $is_xmlrpc ? 'xmlrpc' : 'page' )
			]
		] );
	}
	
	#[Hook( name : 'response.finalize', priority : 1 )]
	public function finalize( string $event, HookResult $result, array $args ) : HookResult {
		$ready		= $result->data['response_ready'] ?? null;
		if ( !$ready ) { return $result; }
		
		$status		= $ready['status'] ?? 200;
		
		// Validate status code
		if ( $status < 100 || $status > 599 ) {
			throw new 
			\InvalidArgumentException( "Invalid HTTP status code: {$status}" );
		}
		
		// Extract response_ready fields
		$headers	= $ready['headers']	?? [];
		$body		= $ready['body']	?? '';
		$source		= $ready['source']	?? 'unknown';
		
		// Handle redirect rules
		$is_redir	= ( $status >= 300 && $status < 400 );
		if ( $is_redir && empty( $headers['Location'] ) ) {
			throw new 
			\RuntimeException( "Redirect requires a Location header" );
		}
		
		// No body for these codes
		if ( 204 === $status || 304 === $status || 400 === $status ) { $body = null; }
		
		// Set response with status and headers
		$response	= 
		$result->data['response'] ?? new Response( 
			config	: $this->config, 
			request	: $request, 
			logger	: $this->logger, 
			code	: $status, 
			headers	: $headers, 
			body	: $body
		);
		if ( !$response instanceof Response ) { return $result; }
		
		// Use gzip, if enabled
		$use_gzip = $ready['use_gzip'] ?? false;
		if ( $use_gzip ) { \ob_start( 'ob_gzhandler' ); }
		
		// Flush buffers and exit
		$response->send_finish();
		
		return $result;	// This wouldn't execute
	}
}


/**
 *  @class Core functionality
 */
final class Main {
	/**
	 *  @var string Startup log file
	 */
	private	readonly	string	$log_file;
	
	/**
	 *  @var bool Run startup sequence in debug mode if true
	 */
	private readonly	bool	$debug;
	
	/**
	 *  @var Errors Common error handler
	 */
	public readonly		Errors	$errors;
	
	/**
	 *  @var bool Runtime sanity check
	 */
	private			bool	$sanity		= false;
	
	/**
	 *  @var string Startup log data, if any
	 */
	private			string	$log_data;
	
	/**
	 *  List of required and optional libraries
	 */
	const LIBS	= [
		'required' => [
			'libxml_clear_errors'	=> 'libxml',
			'mime_content_type'	=> 'fileinfo',
			'mb_strlen'		=> 'mbstring'
		],
		'optional' => [ 
			'normalizer_normalize'	=> 'intl',
			'imagecreatetruecolor'	=> 'GD',
			'mail'			=> 'mail'
		]
	];
	
	/**
	 *  Startup constructor
	 */
	public function __construct() {
		// Prepare startup log file location
		$this->log_file = Storage::base() . 
		\defined( 'STARTUP' ) 
			? ( string ) \constant( 'STARTUP' )
			: 'startup.log';
		
		$this->debug	= \defined( 'DEBUG_MODE' ) ? true : false;
		
		$this->errors	= new Errors();
	}
	
	/**
	 *  Write to log file any saved messages
	 */
	public function write_startup_log() : void {
		// No data to log or startup log ran already?
		if ( 
			empty( $this->log_data ) || 
			\file_exists( $this->log_file ) 
		) { return; }
		
		\error_log( $this->log_data, 3, $this->log_file );
	}
	
	/**
	 *  Application initizlization and prerequisite log
	 */
	private function sanity_log() : void {
		
		// Missing storage
		$miss	= [ 'required' => [], 'optional' => [] ];
		
		// Log any missing required libraries
		foreach ( static::LIBS['required'] as $f => $name ) {
			if ( !\function_exists( $f ) ) {
				$miss['required'][] = $name;
			}
		}
		
		// Optional libraries
		foreach ( static::LIBS['optional'] as $f => $name ) {
			if ( !\function_exists( $f ) ) {
				$miss['optional'][] = $name;
			}
		}
		
		// Check PDO too
		if ( !\defined( 'PDO::ATTR_DEFAULT_FETCH_MODE' ) ) {
			$miss['required'][] = 'pdo-sqlite';
		}
		
		if ( !empty( $miss['required'] ) ) {
			$msg		= 
			'These required library(ies) may be missing or disabled: ' . 
				\implode( ', ', $miss['required'] );
			
			$this->log_data .= 
			Text::truncate( Sanitize::spaces( $msg ), 0, 2048 ) . "\n";
		}
		
		if ( !empty( $miss['optional'] ) ) {
			$msg		= 
			'These recommended function(s) or library(ies) may be missing or disabled: ' . 
				\implode( ', ', $miss['optional'] );
			$this->log_data	.= 
			Text::truncate( Sanitize::spaces( $msg ), 0, 2048 ) . "\n";
		}
		
		// Check sanity with required libraries
		$this->sanity = empty( $miss['required' ] );
	}
	
	/**
	 *  Prepare background environment and exception handling
	 */
	private function environment() : void {
		// Core runs on UTC
		\date_default_timezone_set( 'UTC' );
		// Errors class handles exceptions
		\set_exception_handler( [ $this->errors, 'handler' ] );
		
		if ( $this->debug ) {
			// Start trace in debug mode
			$this->errors->trace( 'Request started', [
				'method'	=> $_SERVER['REQUEST_METHOD'],
				'uri'		=> $_SERVER['REQUEST_URI']
			] );
		}
	}
	
	/**
	 *  Initialization
	 */
	private function boot() : Container {
		\register_shutdown_function( [ $this, 'write_startup_log' ] );
		
		$this->environment();
		$this->sanity_log();
			
		// Sanity check (AKA required libraries) failed?
		if( !$this->sanity ) {
			throw new 
			\RuntimeException( 'Startup sanity checks failed.' );
		}
		
		// Base classes
		$container	= Container::instance();
		
		// Extra functionality
		$hooks		= $container->get( HookLoader::class );
		$plugins	= $container->get( PluginDiscovery::class );
		
		// Core hooks
		$registry	= $container->get( HookRegistry::class );
		
		// Enable shutdown actions
		$shutdown	= new HookShutdown( $registry );
		\register_shutdown_function( [ $shutdown, 'run' ] );
		
		// Disable exploring and don't initialize plugins in debug mode
		$disable	= !$this->debug;
		$hooks->autoload( $disable );
		$plugins->autoload( $disable );
		$plugins->init( $disable );
		
		return $container;
	}
	
	/**
	 *  Main startup sequence
	 */
	public function sequence() : void {
		// Start error capture scope
		$scope = $this->errors->start_scope();
		try {
			$container	= $this->boot();
			
			// URL routing and redirection
			$router		= $container->get( Router::class );
			
			// Call current route
			$router->dispatch();
		} finally {
			// End scope
			$this->errors->end_scope( $scope );
		}
	}
}


/**
 *  Main Bare plugin
 */
#[Plugin( name : 'Bare', priority : 1000 ) ]
#[Info( name : 'Bare', version : '2.0' ) ]
class Bare {
	/**
	 *  @var Config Configuration settings
	 */
	private readonly Config $config;
	
	/**
	 *  @var Language Translation and localization settings
	 */
	private readonly Language	$language;
	
	/**
	 *  @var HookRegistry Event runner
	 */
	private readonly HookRegistry	$hooks;
	
	public function __construct( 
		private readonly Info		$info,
		private readonly Plugin		$meta, 
		private readonly Container	$container
	) {
		$this->config		= $this->container->get( Config::class );
		$this->language		= $this->container->get( Language::class );
		$this->hooks		= $this->container->get( HookRegistry::class );
		
		$asset_dir		= $info->fields['asset_dir']	?? 'assets/';
		$data_dir		= $info->fields['data_dir']	?? 'data/';
		
		$base_dir 		= 
		\is_callable( $asset_dir )
			? $asset_dir()
			: $asset_dir;
		
		$dir			= 
		$this->config->setting( 'asset_dir', $base_dir ); // Build on default
		$dir			= \rtrim( $dir, '/\\' ) . \DIRECTORY_SEPARATOR;
		
		// Register plugin directories for auto-discovery
		$this->hooks->run( 'register_directories', true, [
			'asset_dir'	=> $dir,
			'data_dir'	=> $data_dir
		] );
	}
	
	/**
	 *  Hook event before/after HTML pipeline wrapper helper
	 *  
	 *  @param bool		$is_cached	Resulting HTML is cached in the hook output
	 */
	private function pipeline( bool $is_cached = false ) : HookPipeline {
		return new HookPipeline( 
			registry	: $this->hooks, 
			language	: $this->language, 
			template	: $this->template, 
			is_cached	: $is_cached
		);
	}
	
	private function run_404( string $uri, string $details ) : HookResult {
		return $this->hooks->run( 'error.not_found', false, [
			'uri'		=> $uri,
			
			// TODO: Make this language based
			'message'	=> 'The requested page could not be found',
			'details'	=> $details
		] );
	}
	
	/**
	 *  Populate page metadata
	 *  
	 *  @param string	$title		Overall page title
	 *  @param string	$url		Current page URL
	 *  @param ?string	$desc		Page description
	 */
	private function meta_links( string $title, string $url, ?string $desc ) : array {
		// From config
		$links	= $this->config->setting( 'meta_links', [], 'json' );
		foreach (  $links as $link ) {
			$meta[] = $link;
		}
		
		// Base title
		$meta[] = [ 'name' => 'title', 'content' => $title ];
		
		// OpenGraph
		$meta[]	= [ 'property'	=> 'og:title', 'content' => $title ];
		$meta[]	= [ 'property'	=> 'og:url', 'content' => $url ];
		if ( null !== $desc ) { 
			$meta[]	= [ 'property'	=> 'og:description', 'content' => $desc ]; 
		}
		
		return $meta;
	}
	
	/**
	 *  Links including css
	 */
	private function head_links() : array {
		$links	= [];
		$hooks	= [ 'page.stylesheets'	=> 'stylesheets' ];
		foreach ( $hooks as $name => $value ) {
			$data	= $this->hooks->run( $name, true )->data[$value] ?? [];
			$links	= \array_merge( $links, $data );
		}
		
		return $links;
	}
	
	/**
	 *  Year/Month/Day path string with each segment component
	 */
	private function path_string( array $params ) : string {
		$path	= '';
		$keys	= [ 'year', 'month', 'day' ];
		foreach ( $keys as $key ) {
			if ( !$params[$key] ) { break; }
			$path .= $params[$key] . '/';
		}
		return \rtrim( $path, '/' );
	}
	
	/**
	 *  Format archive title based on starting and ending range
	 */
	private function archive_title( $start, $end ) : string {
		$fmt	= $this->config->setting( 'nice_date', 'F j, Y' );
		return $start->format( $fmt ) . ( $start != $end 
			? ' - ' . $end->format( $fmt ) 
			: '' 
		);
	}
	
	private function file_lookup( \DateTime $start, int $page ) : array {
		$dir	= $this->config->setting( 'post_dir', Storage::base() );
		$limit	= $this->config->setting( 'post_limit', 10 );
		$test	= 
		$this->hooks->run( 'post.file_index', true, [ 
			'base'	=> $dir, 
			'start'	=> $start, 
			'limit'	=> $limit,
			'page'	=> $page
		] );
		
		return $test->data['import_files'] ?? [];
	}
	
	private function archive_lookup( array $params, int $page ) : HookResult {
		return $this->hooks->run( 'post.archive_lookup', true, [
			'year'	=> $params['year']	?? null,
			'month'	=> $params['month']	?? null,
			'day'	=> $params['day']	?? null,
			'page'	=> $page
		] );
	}
	
	#[Route( pattern : '/{year:int}/{month:int}/{day:int}/page{page:int}?', method : 'get' )]
	#[Route( pattern : '/{year:int}/{month:int}/{day:int}', method : 'get' )]
	#[Route( pattern : '/{year:int}/{month:int}/page{page:int}?', method : 'get' )]
	#[Route( pattern : '/{year:int}/{month:int}', method : 'get' )]
	#[Route( pattern : '/{year:int}/page{page:int}?', method : 'get' )]
	#[Route( pattern : '/{year:int}', method : 'get' )]
	public function archive( array $params ) : HookResult {
		[ $start, $end, $page ]	= Util::date_range( $params, true );
		
		$path	= $this->path_string( $params );
		if ( !$start ) {
			return $this->run_404( $path, "No archive entries found for {$path}" );
		}
		
		// Lookup archive posts
		$result	= $this->archive_lookup( $params, $page );
		$posts = $result->data['posts'] ?? [];
		
		if ( !$posts ) {
			// Try files instead
			$files	= $this->file_lookup( $start, $page );
			if ( !$files ) {	
				// TODO: Make this language based
				return $this->run_404( $path, "No archive entries found for {$path}" );
			}
			
			// Files found? Import them
			$this->hooks->run( 'post.import', false, [ 'import_files' => $files ] );
			
			// Try again
			$result	= $this->archive_lookup( $params, $page );
			$posts	= $result->data['posts'] ?? [];
			if ( !$posts ) {
				return $this->run_404( $path, "No archive entries found for {$path}" );
			}
		}
		
		foreach ( $posts as &$post ) {
			$post = $this->hooks->run( 'post.format', [ 'post' => $post ] )->data['post'] ?? [];
		}
		
		// Render archive index 
		$result = $this->hooks->run( 'post.render_index', true, [ 'posts' => $result->data['posts'] ] );
		
		$desc	= $this->config->setting( 'name', 'My Page' );
		
		// Build page wrapper 
		$wrap	= 
		$this->hooks->run( 'page.render', false, [
			'body'		=> $result->get_html(),
			'title'		=> $this->archive_title( $start, $end ),
			'meta_tags'	=> $this->meta_links( $title, $path, $desc ),
			'head_links'	=> $this->head_links(),
			'feeds'		=> [],
			'head_js'	=> [],
			'body_js'	=> [],
			'body_classes'	=> 'page-archive page-' . \strtr( $path, [ '/' => '-' ] )
		] );
		
		// Build final response
		return $this->hooks->run( 'route.handled', true, [ 
			'response_status'	=> 200, 
			'response_content'	=> $wrap->get_html(),
			'response_is_cached'	=> true
		] );
	}
	
	#[Route( pattern : '/{year:int}/{month:int}/{day:int}/{slug:str}', method : 'get' )]
	public function post( array $params ) : HookResult {
		[ $start, $end, $page ]	= Util::date_range( $params, true );

		$path	= $this->path_string( $params ) . "/{$params['slug']}";
		$result = $this->hooks->run( 'post.lookup', true, [ 'path' => $path ] );
		$found	= $result->data['post_found'] ?: false;
		
		if ( !$found ) {
			// Start with request time frame
			$files	= $this->file_lookup( $start, $page );
			if ( !$files ) {
				// Still nothing?
				return $this->run_404( $path, "No post found for {$path}" ); 
			}
			
			$this->hooks->run( 'post.import', true, [ 'import_files' => $files ] );
			$result = $this->hooks->run( 'post.lookup', true, [ 'path' => $path ] );
			$found	= $result->data['post_found'] ?: false;
			
			if ( !$found ) {
				return $this->run_404( $path, "No post found for {$path}" );
			}
		}
		
		$post	= $result->data['post'];
		$single	= $this->hooks->run( 'post.format', [ 'post' => $post ] )->with_template( 'tpl_post' );
		$meta	= $this->meta_links( $post['title'] ?? '', $post['permalink'] ?? '/' );
		$desc	= $this->config->setting( 'name', 'My Page' );
		
		// Render full page
		$wrap	= 
		$this->hooks->run( 'page.render', false, [
			'body'		=> $single->get_html(),
			'title'		=> $poat['title'] . ' - ' . $desc,
			'meta_tags'	=> $meta,
			'head_links'	=> $this->head_links(),
			'feeds'		=> [],
			'head_js'	=> [],
			'body_js'	=> [],
			'body_classes'	=> 'page-post page-' . $post['slug']
		] );
		
		// Response ready
		return $this->hooks->run( 'route.handled', true, [ 
			'response_status'	=> 200, 
			'response_content'	=> $wrap->get_html(),
			'response_is_cached'	=> true
		] );
	}
	
	#[Route( pattern : '/tags/{tag:str}/page{page:int}?', method : 'get' )]
	#[Route( pattern : '/tags/{tag:str}', method : 'get' )]
	public function tags( array $params ) : HookResult {
		$tag	= $params['tag'] ?? '';
		if ( empty( $tag ) ) {
			return $this->run_404( '/tags', 'No tags found' ); 
		}
		
		$page	= ( int ) ( $params['page'] ?? 1 );
		$result = $this->hooks->run( 'post.lookup', true, [ 'tag' => $tag, 'page' => $page ] );
		
		$posts = $result->data['posts'] ?? [];
		
		if ( !$posts ) {
			return $this->run_404( 
				"/tags/{$tag}", 
				"No posts found for tag {$tag} on page {$page}" 
			);
		}
		
		$title	= "Tag {$tag}";
		$desc	= $this->config->setting( 'name', 'My Page' );
		$path	= $page > 1 ? "/tags/{$tag}/page{$page}" : "/tags/{$tag}";
		
		$index	= $this->hooks->run( 'post.render_index', true, [ 'posts' => $result->data['posts'] ] );
		$wrap	= $this->hooks->run( 'page.render', false, [
			'body'		=> $index->get_html(),
			'title'		=> $title . ' - ' . $desc,
			'meta_tags'	=> $this->meta_links( $title, $path, $desc ),
			'head_links'	=> $this->head_links(),
			'feeds'		=> [],
			'head_js'	=> [],
			'body_js'	=> [],
			'body_classes'	=> 'page-archive page-' . \strtr( $path, [ '/' => '-' ] )
		] );
		
		return $this->hooks->run( 'route.handled', true, [ 
			'response_status'	=> 200, 
			'response_content'	=> $wrap->get_html(),
			'response_is_cached'	=> true
		] );
	}
	
	#[Route( pattern : '/feed', method : 'get')]
	public function feed( array $params ) : HookResult {
		// TODO: Search archive
		return $this->hooks->run( 'route.handled', true, [ 
			'response_status'	=> 200, 
			'response_content'	=> 'Bare feed',
			'response_is_cached'	=> true
		] );
	}
	
	#[Route( pattern : '/about/{tree:str}?', method : 'get' )]
	public function about( array $params ) : HookResult {
		// TODO: About page etc...
		return $this->hooks->run( 'route.handled', true, [ 
			'response_status'	=> 200, 
			'response_content'	=> 'Bare about',
			'response_is_cached'	=> true
		] );
	}
	
	#[Route( pattern : '/?find={find:str}/page{page:int}?', method : 'get')]
	#[Route( pattern : '/?find={find:str}', method : 'get')]
	public function search( array $params ) : HookResult {
		// TODO: Search archive
		return $this->hooks->run( 'route.handled', true, [ 
			'response_status'	=> 200, 
			'response_content'	=> 'Bare feed',
			'response_is_cached'	=> true
		] );
		
		die( 'Bare search' );
	}
	
	#[Route( pattern : '/page{page:page}?', method : 'get' )]
	#[Route( pattern : '/', method : 'get' )]
	public function index( array $params ) : HookResult {
		$page	= ( int ) ( $params['page'] ?? 1 );
		
		// Lookup archive posts
		$result	= $this->hooks->run( 'post.index_lookup', true, [ 
			'page' => $page
		] );
		
		$posts	= $result->data['posts'] ?? [];
		if ( !$posts ) {
			$files	= $this->file_lookup( new \DateTime( 'now' ), $page );
			if ( !$files ) {
				return $this->run_404( $path, "No post found for {$path}" ); 
			}
			
			$this->hooks->run( 'post.import', true, [ 'import_files' => $files ] );
			$result = $this->hooks->run( 'post.index_lookup', true, [ 
				'page' => $page
			] );
			
			$posts	= $result->data['posts'] ?? [];
			if ( !$posts ) {
				return $this->run_404( $path, "No post found for {$path}" );
			}
		}
		
		foreach ( $posts as &$post ) {
			// Run formatting on each entry
			$post = $this->hooks->run( 'post.format', [ 'post' => $post ] )->data['post'] ?? [];
		}
		
		$title	= $this->config->setting( 'name', 'My Page' );
		$desc	= $this->config->setting( 'description', 'A Nice Place' );
		$path	= $page > 1 ? "/page{$page}" : "/";
		
		$wrap	= 
		$this->hooks->run( 'page.render', false, [
			'body'		=> $result->get_html(),
			'title'		=> $title,
			'meta_tags'	=> $this->meta_links( $title, $path, $desc ),
			'head_links'	=> $this->head_links(),
			'feeds'		=> [],
			'head_js'	=> [],
			'body_js'	=> [],
			'body_classes'	=> 'page-home page-' . \strtr( $path, [ '/' => '-' ] )
		] );
		
		// Build final response
		return $this->hooks->run( 'route.handled', true, [ 
			'response_status'	=> 200, 
			'response_content'	=> $wrap->get_html(),
			'response_is_cached'	=> true
		] );
	}
}

// Start application
$main	= new Main();
$main->sequence();



