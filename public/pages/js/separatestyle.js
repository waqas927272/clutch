// !-- Script to move styles to bottom --
// Select all style elements
var allStyles = document.querySelectorAll('style');

// Create a style tag to contain all the styles
var styleTag = document.createElement('style');
styleTag.setAttribute('type', 'text/css');

// Concatenate all styles into a single string
var combinedStyles = '';
allStyles.forEach(function(styleTag) {
    combinedStyles += styleTag.innerHTML + '\n';
    styleTag.parentNode.removeChild(styleTag); // Remove the style tag from its parent
});

// Add all styles to the style tag
styleTag.appendChild(document.createTextNode(combinedStyles));

// Append the style tag to the bottom of the document body
document.body.appendChild(styleTag);
