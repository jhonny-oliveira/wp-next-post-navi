=== WP Next Post Navi ===

Contributors: kharim
Tags: next post, previous post, next post link, previous post link, post navigation
Version: 1.9.1
Requires at least: 5.2
Tested up to: 7.1
Stable tag: 1.9.1
Requires PHP: 7.0
License: https://www.gnu.org/licenses/gpl.html

== Description ==

WP Next Post Navi Plugin can easily add a Previous Post and Next Post link on your blog. You can choose to use buttons or text link.

This plugin gives you customization options to make the buttons blend in with your blog's theme. So changed the color to match your blog or to make the buttons stand out.

Use custom text as well or choose to show the blog post title.

If you don't want to use text links or buttons then you have the option to use images. Use your own images or use the ones that comes with the plugin.

When viewing the latest posts on your blog, there will be an option to show a message showing next post coming soon or you can disable it.

You can keep more traffic on your blog. This plugin will encourage your blog visitors to stay on your blog longer and continue reading more blog posts. (This will help to retain your blog visitors and in effect to reduce your bounce rate).

Responsive layout and very lightweight (no javascript).


== Installation ==

= Step 1 =

1. Download zip file and Extract it.
2. Upload wp-next-post-navi folder to your /wp-content/plugins/ folder.
3. Go to the 'Plugins' page in the menu and activate the plugin.

OR

1. Upload the zip file to 'Plugins > Add New' and then activate the plugin.

= Step 2 =

1. Go to Wodpress Admin Panel > Setting > WP Next Post Navi.
2. Choose to navigate within the post category.
3. Reverse the next and previous button location
4. Choose to use button or text link. Change the button and text color
5. You can apply CSS style to Previous and Next Post Links using the CSS Code for Links Box.
6. Change custom text to Previous and Next posts instead of Post Titles, you can enable the Option Custom Text and Set Previous & Next Post Text.
7. Enable or disable Next Post Coming Soon.
8. Change Next Post Coming Soon text.
9. Use images for Next or Previous post.

== Frequently Asked Questions ==

= Where is the best place to show WP Next Post Navi? =

Even though this plugin gives you the option to show the navigation links/buttons at the top and bottom of the post, I think it's best to show it at the bottom of each article. 

= Can I place the navigation myself? =

Yes. Use the [WPNextPrevious] shortcode in a single post or its template. To show only the shortcode, uncheck "Enable Plugin" in the settings.

== Screenshots ==
1. Fancy buttons, text links and images
2. Settings page
3. Navigation below a post
4. Navigation on a phone


== Changelog ==

= 1.9.1 =
* New "Exclude Categories" setting to skip posts in the selected categories

= 1.9.0 =
* Changed: fancy buttons are now styled links instead of buttons inside links. Check custom CSS that targets them
* Changed: deleting the plugin now also deletes its settings
* Changed: WordPress 5.2 and PHP 7.0 are now required
* Better support for screen readers and keyboards
* New "Enable Padding" setting to turn the 20px of space below the navigation on or off
* New setting to use your own "coming soon" image
* Previous and next images now show side by side
* The "Next Post Coming Soon" message now looks the same as the other links and buttons
* The settings page now uses the WordPress Settings API
* Choose between fancy buttons, text links and images with radio buttons, grouped with their own settings
* All text can now be translated
* "Navigate Within Category" no longer hides the navigation on post types without categories
* Nothing is printed when there is no post to link to and no message to show
* The plugin no longer stops the whole site when it cannot load
* Removed unused code

= 1.8.5 =
* Changed: navigation now shows on posts only by default. Enable other post types under "Show On" in the settings
* Changed: button styles no longer affect other buttons on your site
* Changed: buttons with a blank color now use the documented default color
* Feature added to change the arrow text of text links, with a checkbox to turn it on or off
* Removed third-party script and images from the settings page
* Removed the plugin information, donation, blog posts and forum boxes from the settings page
* Removed the donation links from the plugin description and readme
* Navigation no longer appears in excerpts, attachments or secondary loops
* Default images are used when no custom image is set, and images have alt text
* Untitled posts are linked instead of showing "Coming Soon"
* [WPNextPrevious] shortcode now works in templates
* rgb() and hsl() text colors fixed
* Settings link added to the Plugins page
* Labels on the settings page are clickable
* "Use Custom Text", "Show Next Post Coming Soon?" and "Enable Button Shadow?" are now checkboxes
* Button, custom text, arrow text, image and coming soon fields are disabled while their option is off
* Backslashes in custom CSS are kept

= 1.8.4 =
* Fix Stored XSS vulnerability (CVE-2024-34793)

= 1.8.3 =
* New feature added to have rounded corners on Fancy Buttons

= 1.8.2 =
* Feature added to enable or disable Fancy Button shadow

= 1.8.1 =
* "Next Post Coming Soon..." text size fixed
* Changed "Use Custom Text" from a checkbox to a drop down select
* Plugin description and installation instructions updated
* Few minor bug fixes

= 1.8 =
* Multiple bug errors fixed
* You can now change the "Next Post Coming Soon..." text
* Change the next post coming soon color
* Change the next post coming soon text color

= 1.7 =
* Added "Next Post Coming Soon"
* New Donation button added in menu settings
* Added a section with awesome blog posts from plugin author's blog
* Minor bug fixes has been done on the plugin
* Plugin description and information updated

= 1.6 =
* You can use your own images for Previous Post or Next Post link

= 1.5.6 =
* WP Next Post Navi admin settings updated

= 1.5.4 =
* Minor bug error fixed for button hover shadow

= 1.5.3 =
* Minor bug error fixed in admin panel

= 1.5.2 =
* Hover over links post title bug fixed

= 1.5.1 =
* Few minor bugs fixed

= 1.5 =
* Admin Menu added (Settings>WP Next Post Navi)
* Enable plugin or disable using check box
* Position of button added (below post, above post or both)
* Navigate Within Post Category added
* Reverse Navigation added
* CSS Code for links added
* Enable or disable button for for links added
* Option to change previous post or next post text
* Shortcode removed

= 1.0.3 =
* Few bugs were discovered and they were fixed.

= 1.0.2 =
* Screenshots added.
* Plugin description updated.

= 1.0 =
* First version is live.
