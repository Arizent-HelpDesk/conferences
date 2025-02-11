import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import './style.scss'; // Frontend styles
import './editor.scss'; // Editor-specific styles


registerBlockType(metadata.name, {
    ...metadata,
    save: () => null, // Dynamic rendering via PHP
});
