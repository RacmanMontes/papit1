<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livewire Component Test</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    @livewireStyles
    
    <style>
        body { 
            font-family: system-ui, -apple-system, sans-serif; 
            background: #f3f4f6; 
            padding: 20px;
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; 
        }
        .card { 
            background: white; 
            border-radius: 8px; 
            padding: 24px; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); 
            margin-bottom: 20px;
        }
        .debug { 
            background: #1f2937; 
            color: #d1d5db; 
            padding: 16px; 
            border-radius: 6px; 
            font-family: monospace; 
            font-size: 14px; 
            white-space: pre-wrap; 
            margin-top: 20px;
        }
        .success { color: #10b981; }
        .error { color: #ef4444; }
        .info { color: #3b82f6; }
        .test-btn { 
            background: #3b82f6; 
            color: white; 
            border: none; 
            padding: 8px 16px; 
            border-radius: 6px; 
            cursor: pointer; 
            margin-right: 8px; 
            margin-bottom: 8px;
        }
        .test-btn:hover { background: #2563eb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Livewire Component Test</h1>
        
        <div class="card">
            <h2>Test 1: Simple Livewire Component</h2>
            <p>Testing if Livewire is working at all...</p>
            
            <!-- First, test with a VERY simple component -->
            @php
                // Create a simple inline component for testing
            @endphp
            
            <div x-data="{ count: 0 }">
                <p>Alpine.js test: <span x-text="count"></span></p>
                <button @click="count++" class="test-btn">Increment (Alpine)</button>
            </div>
            
            <div id="simple-test">
                <!-- We'll inject a simple component via JavaScript -->
            </div>
        </div>
        
        <div class="card">
            <h2>Test 2: Your ProfilePictureUpload Component</h2>
            <p>This is the actual component you're trying to use:</p>
            
            <div id="component-container" style="min-height: 300px;">
                @livewire('profile-picture-upload')
            </div>
            
            <div style="margin-top: 20px;">
                <button onclick="inspectComponent()" class="test-btn">Inspect Component</button>
                <button onclick="checkProperties()" class="test-btn">Check Properties</button>
                <button onclick="forceRefresh()" class="test-btn">Force Refresh</button>
            </div>
        </div>
        
        <div class="card">
            <h2>Test 3: Manual Component Creation</h2>
            <p>Let's try creating the component manually:</p>
            
            <div id="manual-component"></div>
            
            <button onclick="createManualComponent()" class="test-btn">Create Component Manually</button>
        </div>
        
        <div class="card">
            <h2>Debug Output</h2>
            <div id="debug-output" class="debug">Waiting for tests...</div>
        </div>
    </div>
    
    @livewireScripts
    
    <script>
        const debug = document.getElementById('debug-output');
        
        function log(message, type = 'info') {
            const timestamp = new Date().toLocaleTimeString();
            debug.innerHTML += `<span class="${type}">[${timestamp}] ${message}</span>\n`;
            console.log(`[${type.toUpperCase()}]`, message);
        }
        
        // Clear debug on load
        debug.innerHTML = '';
        log('Page loaded');
        
        // Test 1: Check if Livewire is loaded
        function checkLivewire() {
            log('Checking Livewire...');
            
            if (typeof Livewire === 'undefined') {
                log('❌ Livewire is NOT loaded!', 'error');
                return false;
            }
            
            log(`✅ Livewire ${Livewire.version} is loaded`, 'success');
            
            // Check if components are registered
            const componentNames = Object.keys(Livewire.components?.components || {});
            log(`Found ${componentNames.length} registered components`);
            
            if (componentNames.length > 0) {
                componentNames.forEach(name => {
                    log(`  - ${name}`);
                });
                
                // Check if our component is registered
                if (componentNames.some(name => name.toLowerCase().includes('profile'))) {
                    log('✅ Profile component is registered', 'success');
                } else {
                    log('❌ Profile component NOT found in registered components', 'error');
                }
            }
            
            return true;
        }
        
        // Test 2: Inspect the component
        function inspectComponent() {
            log('\n--- Inspecting Component ---');
            
            // Find all Livewire components on page
            const components = document.querySelectorAll('[wire\\:id]');
            log(`Found ${components.length} Livewire component(s) in DOM`);
            
            components.forEach((element, index) => {
                const componentId = element.getAttribute('wire:id');
                const componentName = element.getAttribute('wire:name');
                
                log(`Component ${index + 1}:`);
                log(`  ID: ${componentId}`);
                log(`  Name: ${componentName}`);
                log(`  HTML Classes: ${element.className}`);
                
                // Try to find it in Livewire
                const livewireComponent = Livewire.find(componentId);
                if (livewireComponent) {
                    log(`  ✅ Found in Livewire`, 'success');
                    
                    // Try to access properties
                    try {
                        const wire = livewireComponent.$wire;
                        log(`  Properties available:`);
                        Object.keys(wire).forEach(key => {
                            if (!key.startsWith('_')) {
                                log(`    - ${key}: ${typeof wire[key]}`);
                            }
                        });
                    } catch (e) {
                        log(`  ❌ Cannot access properties: ${e.message}`, 'error');
                    }
                } else {
                    log(`  ❌ NOT found in Livewire`, 'error');
                }
            });
        }
        
        // Test 3: Check component properties
        function checkProperties() {
            log('\n--- Checking Component Properties ---');
            
            const components = document.querySelectorAll('[wire\\:id]');
            if (components.length === 0) {
                log('❌ No components found', 'error');
                return;
            }
            
            const firstComponent = components[0];
            const componentId = firstComponent.getAttribute('wire:id');
            const livewireComponent = Livewire.find(componentId);
            
            if (!livewireComponent) {
                log('❌ Component not found in Livewire', 'error');
                return;
            }
            
            try {
                const wire = livewireComponent.$wire;
                
                // Check specific properties
                const requiredProps = ['isUploading', 'user', 'profilePictureUrl', 'photo', 'uploadProgress'];
                
                requiredProps.forEach(prop => {
                    if (prop in wire) {
                        const value = wire[prop];
                        log(`✅ ${prop}: ${value !== undefined ? (typeof value === 'object' ? JSON.stringify(value) : value) : 'undefined'}`, 'success');
                    } else {
                        log(`❌ ${prop}: NOT FOUND`, 'error');
                    }
                });
                
                // Check if methods exist
                const requiredMethods = ['uploadProfilePicture', 'removeProfilePicture', 'updatedPhoto'];
                requiredMethods.forEach(method => {
                    if (typeof wire[method] === 'function') {
                        log(`✅ Method ${method} exists`, 'success');
                    } else {
                        log(`❌ Method ${method} NOT found`, 'error');
                    }
                });
                
            } catch (e) {
                log(`❌ Error accessing component: ${e.message}`, 'error');
            }
        }
        
        // Test 4: Create a simple component manually
        function createManualComponent() {
            log('\n--- Creating Manual Component ---');
            
            const container = document.getElementById('manual-component');
            
            // Create a simple Livewire-like component
            container.innerHTML = `
                <div x-data="{ message: 'Hello from manual component', count: 0 }">
                    <h3>Manual Test Component</h3>
                    <p x-text="message"></p>
                    <p>Count: <span x-text="count"></span></p>
                    <button @click="count++" class="test-btn">Increment</button>
                    <button @click="message = 'Button clicked!'" class="test-btn">Change Message</button>
                </div>
            `;
            
            log('✅ Manual component created', 'success');
        }
        
        // Test 5: Force refresh
        function forceRefresh() {
            log('\n--- Force Refreshing ---');
            
            if (typeof Livewire !== 'undefined' && Livewire.forceReload) {
                Livewire.forceReload();
                log('✅ Force reload initiated', 'success');
            } else {
                log('⚠️ Force reload not available', 'info');
                location.reload();
            }
        }
        
        // Run initial checks
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(checkLivewire, 500);
            setTimeout(inspectComponent, 1000);
        });
        
        // Listen for Livewire events
        document.addEventListener('livewire:init', function() {
            log('🔥 Livewire initialized', 'success');
        });
        
        document.addEventListener('livewire:load', function() {
            log('📦 Livewire loaded', 'success');
        });
        
        document.addEventListener('livewire:error', function(event) {
            log(`💥 Livewire error: ${event.detail.message}`, 'error');
            console.error('Livewire error details:', event.detail);
        });
        
        document.addEventListener('livewire:request', function(event) {
            log(`➡️ Request: ${event.detail.method}`, 'info');
        });
        
        document.addEventListener('livewire:response', function(event) {
            log(`⬅️ Response received`, 'info');
        });
    </script>
</body>
</html>