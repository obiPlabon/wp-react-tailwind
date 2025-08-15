import { createRoot } from '@wordpress/element';
import domReady from '@wordpress/dom-ready';
import './styles.css';

domReady( function () {
  const root = document.getElementById('react-admin-root');
  if (root) {
    createRoot(root).render(
      <div id="ra-root">
        <h1 className="tw:text-3xl tw:font-bold tw:underline tw:text-red-500">Hello World</h1>
      </div>
    );
  }
} );
