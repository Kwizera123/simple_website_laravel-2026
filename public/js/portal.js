
        // Simple Single Page state updates
        function navigateTo(element, viewName) {
            // Remove active classes
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Set current link as active
            element.parentElement.classList.add('active');
            
            // Dynamically alter main header string to show reactive updates
            document.getElementById('dynamicHeader').innerText = "View shifted to: " + viewName;
        }

        function logInteraction(actionSource) {
            console.log(`[Interaction Log]: Button action resolved successfully from "${actionSource}"`);
            alert(`${actionSource} triggered successfully using brand accent color #2C5EAD.`);
        }

        // 