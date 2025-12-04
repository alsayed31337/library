import { DOCUMENT, Inject, Injectable, Renderer2, RendererFactory2 } from '@angular/core';

@Injectable({
  providedIn: 'root',
})
export class Lazyloader {
  private renderer: Renderer2

  constructor(rendererFactory: RendererFactory2, @Inject(DOCUMENT) private document: Document) {
    this.renderer = rendererFactory.createRenderer(null, null)
  }

  loadCSS(url: string): Promise<void> {
    return new Promise((resolve, reject) => {
      const link = this.renderer.createElement('link')
      link.rel = 'stylesheet'
      link.href = url
      link.onload = () => resolve() // CSS fully loaded
      link.onerror = () => reject(`Failed to load CSS ${url}`) // Handle load failure
      this.renderer.appendChild(this.document.head, link)
    });
  }

  loadScript(url: string): Promise<void> {
    return new Promise((resolve, reject) => {
      const script = this.renderer.createElement('script')
      script.type = 'text/javascript'
      script.src = url
      script.async = true
      script.onload = () => resolve() // JS fully loaded
      script.onerror = () => reject(`Failed to load JS: ${url}`) // Handle load failure
      this.renderer.appendChild(this.document.head, script)
    });
  }
}