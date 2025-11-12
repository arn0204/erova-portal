// Report client-side errors to Omni
// import ErrorHandler from '../../vendor/omni/log/resources/js/error-reporting';
// let errorHandler = new ErrorHandler();
// errorHandler.listen();

// Import specific bootstrap components to keep bundle size down
// import { Alert, Button, Carousel, Collapse, Dropdown, Modal, Offcanvas, Popover, ScrollSpy, Tab, Toast, Tooltip } from 'bootstrap';

function errorWrap(fn) {
    return () => {
        try {
            fn();
        } catch (error) {
            console.log(error.message);
            console.error(error);
            // errorHandler.report(error.message);
        }
    };
}

const App = {
    init() {
        App.onReady(() => {
            // Handle any start-up requirements
        });
    },
    onReady(fn) {
        if (document.readyState !== 'loading') {
            errorWrap(fn)();
        } else {
            document.addEventListener('DOMContentLoaded', errorWrap(fn));
        }
    },
};

window.App = App;
App.init();

